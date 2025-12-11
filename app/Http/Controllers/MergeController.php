<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Contact;
use App\Models\MergedContact;

class MergeController extends Controller
{
    public function fetchMergeData(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|size:2',
            'ids.*' => 'exists:contacts,id',
        ]);

        $ids = $request->ids;

        $contact1 = Contact::with(['customValues.field','emails','phones'])->find($ids[0]); 
        $contact2 = Contact::with(['customValues.field','emails','phones'])->find($ids[1]);

        if (!$contact1 || !$contact2) {
            return response()->json(['message' => 'One or both contacts not found.'], 404);
        }

        $c1Custom = $contact1->customValues
            ->mapWithKeys(function ($item) {
                $slug = $item->field->field_name_slug ?? null;
                return $slug ? [$slug => $item] : [];
            })
            ->toArray();

        $c2Custom = $contact2->customValues
        ->mapWithKeys(function ($item) {
            $slug = $item->field->field_name_slug ?? null;
            return $slug ? [$slug => $item] : [];
        })
        ->toArray();

        return response()->json([
            'contact1' => array_merge($contact1->toArray(), ['custom_fields_data' => $c1Custom]),
            'contact2' => array_merge($contact2->toArray(), ['custom_fields_data' => $c2Custom]),
        ]);
    }

    public function mergeContacts(Request $request)
    {
        // 1. Validation 
        $request->validate([
            'master_id' => 'required|exists:contacts,id',
            'duplicate_id' => 'required|exists:contacts,id|different:master_id',
        ]);

        $masterId = (int) $request->master_id;
        $duplicateId = (int) $request->duplicate_id;

        // \Log::info("mergeContacts called. masterId: {$masterId}, duplicateId: {$duplicateId}");

        // Get original duplicate snapshot BEFORE modifications
        $duplicateOriginal = Contact::with(['emails','phones','customFields'])
            ->find($duplicateId);
        if (! $duplicateOriginal) {
            return response()->json(['message' => 'Duplicate contact not found'], 404);
        }
        $secondarySnapshot = $duplicateOriginal->toArray();

        DB::beginTransaction();

        try {
            $master = Contact::with(['emails','phones','customValues.field'])->findOrFail($masterId);
            $duplicate = Contact::with(['emails','phones','customValues.field'])->findOrFail($duplicateId);

            if (! $master || ! $duplicate) {
                DB::rollBack();
                return response()->json(['message' => 'Master or Duplicate contact not found.'], 404);
            }

            // Step 2: Custom Fields Merge

            $masterCustomFields = $master->customValues
                ->mapWithKeys(function ($item) {
                    $slug = $item->field->field_name_slug ?? null;
                    
                    if ($slug) {
                        return [$slug => $item]; 
                    }
                    return [];
                });
            
            $duplicateCustomFields = $duplicate->customValues
                ->mapWithKeys(function ($item) {
                    $slug = $item->field->field_name_slug ?? null;
                    if ($slug) {
                        return [$slug => $item];
                    }
                    return [];
                });

            $allKeys = $masterCustomFields->keys()
                             ->merge($duplicateCustomFields->keys())
                             ->unique();
            
            foreach ($allKeys as $key => $fieldKey) {

                $inputName = 'master_source_cf_'.$fieldKey;
                $keepMaster = true;

                if ($request->has($inputName)) {
                    $keepMaster = ((string)$request->input($inputName) === (string)$masterId);
                }

                $mcf = $masterCustomFields->get($fieldKey);
                $dcf = $duplicateCustomFields->get($fieldKey);

                if ($mcf && $dcf) {
                    if (! $keepMaster) {
                        // copy duplicate value into master's record
                        $mcf->value = $dcf->value;
                        $mcf->save();
                    }
                    // delete duplicate CF record (we'll keep snapshot in merged table)
                    $dcf->delete();
                } elseif (! $mcf && $dcf) {
                    // master lacks this custom field -> transfer it
                    $dcf->contact_id = $masterId;
                    $dcf->save();
                }
            }

            // Step 3: Related Records (Notes, Activities) Merge

            // A. Emails (Duplicate Emails Logic)

            $transferRelated = function($duplicateRelation, $masterRelationName, $uniqueKeyName, $isPrimaryCol) use ($master, $duplicate, $masterId, $duplicateId) {
                $mItems = $master->$masterRelationName->pluck($uniqueKeyName)->map(fn($v) => (string)$v)->toArray();
                foreach ($duplicate->$duplicateRelation as $item) {
                    $identifier = (string)$item->$uniqueKeyName;
                    if (in_array($identifier, $mItems)) {
                        // already exists on master -> just delete duplicate item
                        $item->delete();
                        continue;
                    }
                    // transfer: unset primary if master already has a primary
                    if ($item->$isPrimaryCol) {
                        $masterHasPrimary = $master->$masterRelationName->contains(fn($it) => (bool)$it->$isPrimaryCol);
                        if ($masterHasPrimary) {
                            $item->$isPrimaryCol = 0;
                        }
                    }
                    $item->contact_id = $masterId;
                    $item->save();
                }
            };

            if ($duplicate->relationLoaded('emails') || method_exists($duplicate, 'emails')) {
                $duplicate->load('emails');
                $master->load('emails');
                $transferRelated('emails', 'emails', 'email', 'is_primary');
            }

            if ($duplicate->relationLoaded('phones') || method_exists($duplicate, 'phones')) {
                $duplicate->load('phones');
                $master->load('phones');
                $transferRelated('phones', 'phones', 'phone_number', 'is_primary');
            }

            // Step 4: Tracking & Data Retention

            MergedContact::create([
                'master_contact_id' => $masterId,
                'merged_contact_id' => $duplicateId,
                'secondary_data_retained' => [
                    'standard_fields_before_merge' => $secondarySnapshot,
                    'emails_before_merge' => $duplicateOriginal->emails->toArray(),
                    'phones_before_merge' => $duplicateOriginal->phones->toArray(),
                    'custom_fields_before_merge' => $duplicateOriginal->customFields->toArray(),
                ],
            ]);

            $duplicate->is_merged = 1;
            $duplicate->merged_to_contact_id = $masterId;
            $duplicate->save();

            DB::commit();

            return response()->json(['message' => 'Contacts merged successfully! Record tracked in MergedContacts table.', 'master_id' => $masterId], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Contact Merging failed: " . $e->getMessage());
            return response()->json(['message' => 'An error occurred during merging. Please check logs.'], 500);
        }
    }

}
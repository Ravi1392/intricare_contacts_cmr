<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Contact;
use App\Models\ContactEmail;
use App\Models\ContactPhone;
use App\Models\CustomField;
use App\Models\CustomFieldValue;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::query()->with([
                'emails' => function($q) {
                    $q->select('id','contact_id','email','is_primary')
                    ->orderByDesc('is_primary');
                },
                'phones' => function($q) {
                    $q->select('id','contact_id','phone_number','is_primary')
                    ->orderByDesc('is_primary');
                }
            ])->select(['id','name','gender','is_merged','merged_to_contact_id','created_at']);

        if ($request->name) {
            $contacts->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->email) {
            $searchTerm = '%' . $request->email . '%';
        
            $contacts->whereHas('emails', function ($query) use ($searchTerm) {
                $query->where('email', 'like', $searchTerm);
            });
        }

        if ($request->gender) {
            $contacts->where('gender', $request->gender);
        }
        
        // Pagination (10 contacts per page)
        $contacts = $contacts->latest()->paginate(10);
        
        if ($request->ajax()) {

            $html = view('components.contact_rows', compact('contacts'))->render();
            
            return response()->json([
                'html' => $html,
                'has_more' => $contacts->hasMorePages(), 
                'next_page' => $contacts->currentPage() + 1,
            ]);
        }

        return view('contacts.index', compact('contacts'));
    }

    public function save(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255', 
                'profile_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
                'additional_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // Max 5MB
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $contact = new Contact();

            $contact->name = $request->name;
            $contact->gender = $request->gender;
        
            //Image store logic
            if ($request->hasFile('profile_file')) {
                $image = $request->file('profile_file');
                $imagePath = public_path('/assets/images/profile_file/');
                
                if (!file_exists($imagePath)) {
                    mkdir($imagePath, 0775, true);
                }
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move($imagePath, $imageName);
                
                $contact->profile_file = $imageName;
            }

            //File store Logic
            if ($request->hasFile('additional_file')) {
                $file = $request->file('additional_file');
                $imagePath = public_path('/assets/images/contact_documents/');
                
                if (!file_exists($imagePath)) {
                    mkdir($imagePath, 0775, true);
                }
                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $file->move($imagePath, $imageName);
                
                $contact->additional_file = $imageName;
            }

            $contact->save();

            if($contact){
                
                if ($request->email) {
                    $contact->emails()->create([
                        'email' => $request->email,
                        'is_primary' => true
                    ]);
                }

                if ($request->phone) {
                    $contact->phones()->create([
                        'phone_number' => $request->phone,
                        'is_primary' => true
                    ]);
                }

                if ($request->has('custom_field_name') && is_array($request->custom_field_name)) {

                    $fieldNames = $request->custom_field_name;
                    $fieldValues = $request->custom_field_value;
                    $fieldTypes = $request->custom_field_type ?? [];
                    
                    foreach ($fieldNames as $index => $fieldName) {

                        $fieldName = trim($fieldName);
                        $value = $fieldValues[$index] ?? null;

                        $fieldType = $fieldTypes[$index] ?? 'text';

                        if (!empty($fieldName) && !empty($value)) {
                            
                            $slug = Str::slug($fieldName, '_');

                            $customField = CustomField::firstOrCreate(
                                [
                                    'field_name' => $fieldName,
                                    'field_type' => $fieldType
                                ], 
                                [
                                    'field_name_slug' => $slug.'_'.$fieldType,
                                    'field_type' => $fieldType
                                ] 
                            );
                            
                            $contact->customValues()->create([
                                'custom_field_id' => $customField->id,
                                'value' => $value,
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            return response()->json(['message' => 'Contact created successfully!'], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error creating contact.', 'error' => $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->load(['emails', 'phones', 'customValues.field']);

        $email = $contact->emails->map(function($e){ return ['id'=>$e->id, 'email'=>$e->email, 'is_primary'=>$e->is_primary]; })->toArray();

        $phone = $contact->phones->map(function($p){ return ['id'=>$p->id, 'phone_number'=>$p->phone_number,'is_primary'=>$p->is_primary]; })->toArray();

        return response()->json([
            'contact' => [
                'id' => $contact->id,
                'name' => $contact->name,
                'gender' => $contact->gender,
                'profile_file' => $contact->profile_file,
                'additional_file' => $contact->additional_file,
                'primary_email' => optional($contact->emails->first())->email,
                'email' => $email,
                'primary_phone' => optional($contact->phones->first())->phone_number,
                'phone' => $phone,
                'is_merged' => $contact->is_merged,
                'merged_to_contact_id' => $contact->merged_to_contact_id,
                'custom_field_values' => $contact->customValues->map(function ($value) {
                    return [
                        'id' => $value->id, // custom_field_values.id 
                        'value' => $value->value,
                        'field' => [
                            'field_name' => $value->field->field_name,
                            'field_type' => $value->field->field_type,
                        ]
                    ];
                })
            ]
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $emailRule = 'required|email|max:255';

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'emails' => 'required|array|min:1',
                'emails.*.email' => $emailRule,
                'phones' => 'nullable|array',
                'phones.*.phone_number' => 'nullable|string|max:255',
                'primary_email_index' => 'required|string',
                'primary_phone_index' => 'nullable|string',
                'profile_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:2048', 
                'additional_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $submittedEmails = array_column($request->emails, 'email');

        $duplicateEmails = ContactEmail::whereIn('email', $submittedEmails)
            ->where('contact_id', '!=', $contact->id)
            ->pluck('email')
            ->toArray();

        if (!empty($duplicateEmails)) {
            return response()->json([
                'errors' => ['emails.0.email' => ['The following email(s) are already used by another contact: ' . implode(', ', $duplicateEmails)]]
            ], 422);
        }

        DB::beginTransaction();

        try {

            $contact->name = $request->name;
            $contact->gender = $request->gender;
            
            // Profile Image Logic
            if ($request->hasFile('profile_file')) {
                //Checked old profile image and remove
                if ($contact->profile_file && file_exists(public_path('/assets/images/profile_file/' . $contact->profile_file))) {
                    unlink(public_path('/assets/images/profile_file/' . $contact->profile_file));
                }

                //add new profile image
                $image = $request->file('profile_file');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('/assets/images/profile_file/'), $imageName);
                $contact->profile_file = $imageName;
            }

            // Additional File Logic
            if ($request->hasFile('additional_file')) {
                // Checked old file and remove
                if ($contact->additional_file && file_exists(public_path('/assets/images/contact_documents/' . $contact->additional_file))) {
                    unlink(public_path('/assets/images/contact_documents/' . $contact->additional_file));
                }
                // Upload new file
                $file = $request->file('additional_file');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('/assets/images/contact_documents/'), $fileName);
                $contact->additional_file = $fileName;
            }

            $contact->save();

            $submittedEmailIds = [];
            $primaryEmailIndex = $request->primary_email_index;

            foreach ($request->emails as $index => $emailData) {
                $emailId = $emailData['id'] ?? null;
                $isPrimary = ($index == $primaryEmailIndex);

                if (!empty($emailData['email'])) {
                    
                    $contactEmail = $contact->emails()->updateOrCreate(
                        ['id' => $emailId],
                        [
                            'email' => $emailData['email'],
                            'is_primary' => $isPrimary,
                        ]
                    );
                    $submittedEmailIds[] = $contactEmail->id;
                }
            }

            if (!empty($submittedEmailIds)) {
                $contact->emails()->whereNotIn('id', $submittedEmailIds)->delete();
            } else {
                $contact->emails()->delete();
            }

            $submittedPhoneIds = [];
            $primaryPhoneIndex = $request->primary_phone_index;

            if ($request->has('phones')) {
                foreach ($request->phones as $index => $phoneData) {

                    $phoneId = $phoneData['id'] ?? null;
                    $isPrimary = ($index == $primaryPhoneIndex); 
                    
                    if (!empty($phoneData['phone_number'])) {
                        $contactPhone = $contact->phones()->updateOrCreate(
                            ['id' => $phoneId],
                            [
                                'phone_number' => $phoneData['phone_number'],
                                'is_primary' => $isPrimary,
                            ]
                        );
                        $submittedPhoneIds[] = $contactPhone->id;
                    }
                }
            }
            
            if (!empty($submittedPhoneIds)) {
                $contact->phones()->whereNotIn('id', $submittedPhoneIds)->delete();
            } else {
                $contact->phones()->delete();
            }

            //Custome fields logic
            $currentCustomValueIds = $contact->customValues()->pluck('id')->toArray();
            $submittedCustomValueIds = $request->custom_value_id ?? [];

            $valuesToDelete = array_diff($currentCustomValueIds, $submittedCustomValueIds);
            if (!empty($valuesToDelete)) {
                CustomFieldValue::whereIn('id', $valuesToDelete)->delete();
            }

            if ($request->has('custom_field_name') && is_array($request->custom_field_name)) {

                $fieldNames = $request->custom_field_name;
                $fieldValues = $request->custom_field_value ?? [];
                $fieldTypes = $request->custom_field_type ?? [];
                $fieldValueIds = $request->custom_value_id ?? [];
                
                foreach ($fieldNames as $index => $fieldName) {
                    $fieldName = trim($fieldName);

                    $valueIdStr = $fieldValueIds[$index] ?? null;
                    $fieldType = $fieldTypes[$index] ?? 'text';

                    $value = $fieldValues[$index] ?? null;

                    $valueId = $valueIdStr ? (int)$valueIdStr : null;

                    if (!empty($fieldName) && !empty($value)) {

                        $slug = Str::slug($fieldName, '_');
                        
                        // a. Custom Field Definition (field_name)
                        $customField = CustomField::firstOrCreate(
                            [
                                'field_name' => $fieldName,
                                'field_type' => $fieldType
                            ], 
                            [
                                'field_name_slug' => $slug.'_'.$fieldType,
                            ] 
                        );

                        $finalValue = $value;
                        if ($finalValue === null) continue;

                        $data = [
                            'custom_field_id' => $customField->id, 
                            'value' => $value,
                        ];
                        
                        if ($valueId) {
                            $contact->customValues()
                                    ->where('id', $valueId)
                                    ->update($data);
                        } else {
                            $contact->customValues()->create($data);
                        }

                    }
                    else if (!empty($fieldName) && empty($value) && $valueId) {
                        CustomFieldValue::where('id', $valueId)->delete();
                    }
                }
            }
            
            DB::commit();
            return response()->json(['message' => 'Contact updated successfully!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating contact.', 'error' => $e->getMessage()], 500);
        }
    }

    public function delete($id) {
        
        $delete_contact = Contact::where('id', $id)->delete();

        if ($delete_contact) {
            return response()->json(['message' => 'Contact deleted successfully!']);
        } else {
            return response()->json(['message' => 'Error deleting contact.'], 500);
        }
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:contacts,id',
        ]);

        $ids = $request->ids;

        try {
            $deletedCount = Contact::destroy($ids); 
            
            return response()->json([
                'message' => "Successfully deleted {$deletedCount} contacts.",
            ]);

        } catch (\Exception $e) {
            // Error handling
            \Log::error('Bulk Delete Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error processing bulk delete request.',
            ], 500);
        }
    }

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'gender',
        'profile_file',
        'additional_file',
        'is_merged',
        'merged_to_contact_id',
    ];

    public function emails()
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function phones()
    {
        return $this->hasMany(ContactPhone::class);
    }

    public function customValues()
    {
        return $this->hasMany(CustomFieldValue::class, 'contact_id');
    }

    public function customFields()
    {
        return $this->hasManyThrough(
            CustomField::class, 
            CustomFieldValue::class,
            'contact_id',
            'id',
            'id',
            'custom_field_id'
        );
    }
}
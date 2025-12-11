<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomField extends Model {

    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'custom_fields';

    protected $fillable = [
        'field_name', 
        'field_name_slug', 
        'field_type'
    ];

    public function values()
    {
        return $this->hasMany(CustomFieldValue::class);
    }

}

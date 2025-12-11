<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MergedContact extends Model {

    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'merged_contacts';

    protected $fillable = [
        'master_contact_id',
        'merged_contact_id',
        'secondary_data_retained',
    ];

    protected $casts = [
        'secondary_data_retained' => 'array', 
        'merged_at' => 'datetime',
    ];

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactPhone extends Model
{
    use SoftDeletes;
    
    protected $table = 'contact_phones';

    protected $fillable = [
        'contact_id',
        'phone_number',
        'is_primary',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
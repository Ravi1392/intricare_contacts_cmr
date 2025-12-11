<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactEmail extends Model
{
    use SoftDeletes;

    protected $table = 'contact_emails';
    
    protected $fillable = [
        'contact_id',
        'email',
        'is_primary',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
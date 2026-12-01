<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'notes',
        'photo',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

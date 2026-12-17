<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Holdings extends Model
{
    protected $fillable = [
        'name',
        'address',
        'website',
        'email',
        'phone',
        'bio',
    ];


    public function user() {
        return $this->belongsTo(User::class);
    }
}


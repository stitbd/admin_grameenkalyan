<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerCard extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'issued_at'  => 'date',
        'expires_at' => 'date',
    ];
}
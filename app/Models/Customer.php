<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use HasFactory;
    protected $guarded = [];
    protected $hidden = [
        'password',
        'remember_token',
        'otp_hash',
        'otp_attempts',
        'otp_expires_at',
        'otp_verified_at',
    ];

    protected $casts = [
        'otp_expires_at'  => 'datetime',
        'otp_verified_at' => 'datetime',
    ];

    public function cards()
    {
        return $this->hasMany(CustomerCard::class);
    }

    // current active card (status = 1), latest one
    public function activeCard()
    {
        return $this->hasOne(CustomerCard::class)->where('status', 1)->latest('id');
    }
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}

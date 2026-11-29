<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function healthCenter()
    {
        return $this->belongsTo(HealthCenter::class, 'health_center_id');
    }
    public function details()
    {
        return $this->hasMany(OrderDetails::class, 'order_id');
    }
    public function customizeDetails()
    {
        return $this->hasMany(CustomizePackageOrderDetails::class, 'order_id');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id');
    }
}
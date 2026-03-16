<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'customer_id', 
    'item_name', 
    'category', 
    'expiry_date', 
    'reminders', 
    'notes'
];

   public function customer() {
    return $this->belongsTo(Customer::class);
}
}

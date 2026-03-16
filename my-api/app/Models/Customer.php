<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable 
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'email',
        'full_name',
        'username',
        'password',
        'is_pro',
        'confirm_password',
    ];

   public function items() {
    return $this->hasMany(Item::class, 'customer_id'); 
}
}
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role', 'status', 'last_login_at'
    ];

    protected $hidden = [
        'password', 'remember_token',
        'last_login_at' => 'datetime',
        'status' => 'string'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }
}
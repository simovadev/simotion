<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'password',
        'stripe_customer_id',
        'access_token',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'access_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function paymentRequests()
    {
        return $this->hasMany(PaymentRequest::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active');
    }

    public static function generateAccessToken(): string
    {
        return Str::random(64);
    }

    public function getPendingPaymentsCount(): int
    {
        return $this->paymentRequests()->where('status', 'pending')->count();
    }

    public function getTotalPaid(): float
    {
        return $this->paymentRequests()->where('status', 'paid')->sum('amount');
    }

    public function getTotalPending(): float
    {
        return $this->paymentRequests()->where('status', 'pending')->sum('amount');
    }
}

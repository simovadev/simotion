<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'description',
        'type',
        'total_amount',
        'paid_amount',
        'status',
        'start_date',
        'deadline',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'start_date' => 'date',
        'deadline' => 'date',
        'completed_at' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function paymentRequests()
    {
        return $this->hasMany(PaymentRequest::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function getRemainingAmount(): float
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function getProgressPercentage(): int
    {
        if ($this->total_amount <= 0) return 0;
        return min(100, (int) (($this->paid_amount / $this->total_amount) * 100));
    }

    public static function getTypeLabel(string $type): string
    {
        return match ($type) {
            'vitrine' => 'Site Vitrine',
            'ecommerce' => 'E-commerce',
            'saas' => 'SaaS / App Web',
            'automation' => 'Automatisation',
            'custom' => 'Projet sur mesure',
            default => $type,
        };
    }

    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'En attente',
            'in_progress' => 'En cours',
            'review' => 'En révision',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            default => $status,
        };
    }

    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'pending' => 'yellow',
            'in_progress' => 'blue',
            'review' => 'purple',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }
}

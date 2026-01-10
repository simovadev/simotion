<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'project_id',
        'title',
        'description',
        'amount',
        'type',
        'status',
        'stripe_payment_intent_id',
        'stripe_checkout_session_id',
        'paid_at',
        'due_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'due_date' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public static function getTypeLabel(string $type): string
    {
        return match ($type) {
            'deposit' => 'Acompte (50%)',
            'milestone' => 'Étape',
            'final' => 'Solde final (50%)',
            'maintenance' => 'Maintenance',
            'other' => 'Autre',
            default => $type,
        };
    }

    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'En attente',
            'paid' => 'Payé',
            'cancelled' => 'Annulé',
            'refunded' => 'Remboursé',
            default => $status,
        };
    }

    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'pending' => 'yellow',
            'paid' => 'green',
            'cancelled' => 'gray',
            'refunded' => 'red',
            default => 'gray',
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function markAsPaid(?string $paymentIntentId = null): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
            'stripe_payment_intent_id' => $paymentIntentId,
        ]);

        // Update project paid amount if linked
        if ($this->project) {
            $this->project->increment('paid_amount', $this->amount);
        }
    }
}

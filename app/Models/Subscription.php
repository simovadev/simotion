<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'project_id',
        'plan',
        'stripe_subscription_id',
        'stripe_price_id',
        'status',
        'current_period_start',
        'current_period_end',
        'cancelled_at',
    ];

    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public static function getPlanLabel(string $plan): string
    {
        return match ($plan) {
            'basique' => 'Maintenance Basique',
            'premium' => 'Maintenance Premium',
            default => $plan,
        };
    }

    public static function getPlanPrice(string $plan): int
    {
        return match ($plan) {
            'basique' => 15,
            'premium' => 39,
            default => 0,
        };
    }

    public static function getPlanFeatures(string $plan): array
    {
        $features = [
            'basique' => [
                'Hébergement gratuit',
                'Mises à jour de sécurité',
                'Monitoring 24/7',
                'Support par email',
            ],
            'premium' => [
                'Tout du forfait Basique',
                'Nom de domaine gratuit',
                'Hébergement optimisé',
                'Support prioritaire WhatsApp',
                'Backups quotidiens',
            ],
        ];

        return $features[$plan] ?? [];
    }

    public static function getPlanFeaturesWithHighlight(string $plan): array
    {
        $features = [
            'basique' => [
                ['text' => 'Hébergement gratuit', 'highlight' => false],
                ['text' => 'Mises à jour de sécurité', 'highlight' => false],
                ['text' => 'Monitoring 24/7', 'highlight' => false],
                ['text' => 'Support par email', 'highlight' => false],
            ],
            'premium' => [
                ['text' => 'Tout du forfait Basique', 'highlight' => false],
                ['text' => 'Nom de domaine gratuit', 'highlight' => true],
                ['text' => 'Hébergement optimisé', 'highlight' => true],
                ['text' => 'Support prioritaire WhatsApp', 'highlight' => false],
                ['text' => 'Backups quotidiens', 'highlight' => false],
            ],
        ];

        return $features[$plan] ?? [];
    }

    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            'active' => 'Actif',
            'cancelled' => 'Annulé',
            'past_due' => 'Paiement en retard',
            'paused' => 'En pause',
            default => $status,
        };
    }

    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'active' => 'green',
            'cancelled' => 'gray',
            'past_due' => 'red',
            'paused' => 'yellow',
            default => 'gray',
        };
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}

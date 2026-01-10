<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'ip_address',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public static function getUnreadCount(): int
    {
        return static::where('is_read', false)->count();
    }

    public static function getSubjectLabel(string $subject): string
    {
        return match ($subject) {
            'projet' => 'Nouveau projet',
            'devis' => 'Demande de devis',
            'collaboration' => 'Collaboration',
            'autre' => 'Autre',
            default => $subject,
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToeslagApplication extends Model
{
    use HasFactory;

    public const TYPES = [
        'huurtoeslag' => 'Huurtoeslag',
        'zorgtoeslag' => 'Zorgtoeslag',
        'kinderopvangtoeslag' => 'Kinderopvangtoeslag',
    ];

    public const STATUSES = [
        'in_behandeling' => 'In behandeling',
        'goedgekeurd' => 'Goedgekeurd',
        'afgewezen' => 'Afgewezen',
        'ingetrokken' => 'Ingetrokken',
    ];

    protected $fillable = [
        'type',
        'status',
        'details',
        'toelichting',
        'admin_notitie',
        'beoordeeld_op',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'beoordeeld_op' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function isPending(): bool
    {
        return $this->status === 'in_behandeling';
    }

    /**
     * Approve the application. A note for the user is optional.
     */
    public function approve(?string $adminNotitie = null): void
    {
        $this->markAsReviewed('goedgekeurd', $adminNotitie);
    }

    /**
     * Reject the application. The user must always be told why.
     */
    public function reject(string $adminNotitie): void
    {
        $this->markAsReviewed('afgewezen', $adminNotitie);
    }

    private function markAsReviewed(string $status, ?string $adminNotitie): void
    {
        $this->update([
            'status' => $status,
            'admin_notitie' => $adminNotitie,
            'beoordeeld_op' => $this->freshTimestamp(),
        ]);
    }
}

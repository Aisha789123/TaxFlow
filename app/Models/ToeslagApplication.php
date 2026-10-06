<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToeslagApplication extends Model
{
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
}

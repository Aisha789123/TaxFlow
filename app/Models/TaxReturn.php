<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'year',
        'status',
        'amount',
        'submitted_at',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'deadline' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'klantnummer',
        'date_of_birth',
        'street',
        'house_number',
        'postal_code',
        'city',
        'iban',
        'number_of_children',
        'annual_income',
        'has_partner',
        'partner_name',
        'partner_date_of_birth',
        'partner_income',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'number_of_children' => 'integer',
            'annual_income' => 'decimal:2',
            'has_partner' => 'boolean',
            'partner_date_of_birth' => 'date',
            'partner_income' => 'decimal:2',
            'is_blocked' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked === true;
    }

    public function taxReturns(): HasMany
    {
        return $this->hasMany(TaxReturn::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function toeslagApplications(): HasMany
    {
        return $this->hasMany(ToeslagApplication::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Application user (customers and staff share this table; role is assigned via
 * spatie/laravel-permission). Framework table `users` keeps default snake_case
 * column names.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'is_active',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'phone_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'is_active'            => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    /** Saved delivery addresses. */
    public function Addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'nUserID');
    }

    /** Orders placed by this user. */
    public function Orders(): HasMany
    {
        return $this->hasMany(Order::class, 'nUserID');
    }

    /** Prescriptions uploaded by this user. */
    public function Prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'nUserID');
    }

    /** Linked social (OAuth2) login accounts. */
    public function SocialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class, 'nUserID');
    }

    /** True when the user holds any staff role (admin panel access). */
    public function IsStaff(): bool
    {
        return $this->hasAnyRole(\App\Enums\RoleName::StaffRoles());
    }
}

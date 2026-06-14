<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // jika memang ada kolom role pada tabel users

        // tambahan sesuai database
        'phone',
        'avatar',
        'status',
        'two_fa_enabled',
        'sso_provider',
        'sso_id',
        'last_login_at',
    ];

    // Helper cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Relasi Activity Log
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Relasi Notification
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Journal yang dibuat user
     */
    public function createdJournals()
    {
        return $this->hasMany(Journal::class, 'created_by');
    }

    /**
     * Journal yang disetujui user
     */
    public function approvedJournals()
    {
        return $this->hasMany(Journal::class, 'approved_by');
    }

    /**
     * Bank Reconciliation
     */
    public function bankReconciliations()
    {
        return $this->hasMany(BankReconciliation::class, 'reconciled_by');
    }

    /**
     * Closing Period
     */
    public function closingPeriods()
    {
        return $this->hasMany(ClosingPeriod::class, 'closed_by');
    }

    /**
     * Donation Verification
     */
    public function donationVerifications()
    {
        return $this->hasMany(DonationVerification::class, 'verified_by');
    }

    /**
     * Inventory Movement
     */
    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class, 'created_by');
    }

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'two_fa_enabled'    => 'boolean',
            'password'          => 'hashed',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES = ['member' => 'Member', 'admin' => 'Administrator', 'super_admin' => 'Super administrator'];

    public const STATUSES = [
        'pending_email' => 'Awaiting email confirmation',
        'pending_approval' => 'Awaiting approval',
        'approved' => 'Approved',
        'rejected' => 'Declined',
        'suspended' => 'Suspended',
    ];

    // role and status are deliberately not mass assignable.
    protected $fillable = ['name', 'email', 'password', 'phone', 'organisation', 'interest'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}

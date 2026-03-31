<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'telephone',
        'langue',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // Role helpers
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin') || $this->hasRole('super_admin');
    }

    public function isFormateur(): bool
    {
        return $this->hasRole('formateur');
    }

    public function isParticipant(): bool
    {
        return $this->hasRole('participant');
    }

    public function dashboardRoute(): string
    {
        if ($this->hasRole('super_admin')) {
            return 'super_admin.dashboard';
        } elseif ($this->hasRole('admin')) {
            return 'admin.dashboard';
        } elseif ($this->hasRole('formateur')) {
            return 'formateur.dashboard';
        }

        return 'participant.dashboard';
    }

    public function primaryRoleName(): string
    {
        return $this->getRoleNames()->first() ?? 'participant';
    }

    public function primaryRoleLabel(): string
    {
        return match ($this->primaryRoleName()) {
            'super_admin' => __('ui.role_super_admin'),
            'admin' => __('ui.role_admin'),
            'formateur' => __('ui.role_formateur'),
            'participant' => __('ui.role_participant'),
            default => Str::of($this->primaryRoleName())->replace('_', ' ')->title()->toString(),
        };
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'participant_id');
    }

    public function trainingSessions()
    {
        return $this->hasMany(TrainingSession::class, 'formateur_id');
    }
}

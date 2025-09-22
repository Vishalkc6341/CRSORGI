<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasRoles;
use App\Enums\UserRole;
class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'balance',
        'balance_before',
        'balance_after',
        'visible_password',
        'role',
        'status',
        'created_by',
        'created_by_role',
        'delete_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'balance_before',
        'balance_after',
        'two_factor_recovery_codes',
        'two_factor_secret',
        'delete_status',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
        ];
    }
    public function userDetails(): HasOne
    {
        return $this->hasOne(UserDetails::class);
    }

    /**
     * Get the user who created this user.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the mobile updates applied by this user.
     */
    public function mobileUpdates(): HasMany
    {
        return $this->hasMany(AadharAppliedData::class, 'appliedby');
    }

    /**
     * Scope a query to only include users by role.
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->whereHas('userDetails', function($q) {
            $q->where('status', '1');
        });
    }

    /**
     * Scope a query to only include inactive users.
     */
    public function scopeInactive($query)
    {
        return $query->whereHas('userDetails', function($q) {
            $q->where('status', '0');
        });
    }
    public function scopeByUserId($query, $user_id)
    {
        return $query->where('id', $user_id);
    }

	/**
	 * Accessor: numeric role id derived from enum
	 */
	public function getRoleIdAttribute(): ?int
	{
		if (!$this->role) {
			return null;
		}
		return UserRole::from($this->role)->id();
	}

	/**
	 * Accessor: role enum instance
	 */
	public function getRoleEnumAttribute(): ?UserRole
	{
		if (!$this->role) {
			return null;
		}
		return UserRole::from($this->role);
	}
}

<?php

namespace App\Models;

use App\Modules\User\Domain\Contracts\QrCodeable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/**
 * Class User
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property string|null $avatar
 * @property string|null $qr_path
 * @property bool $is_active
 * @property string|null $google_id
 * @property bool $two_factor_enabled
 * @property string|null $two_factor_secret
 * @property string|null $remember_token
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $phone_verified_at
 * @property Carbon|null $last_login_at
 * @property string|null $last_login_ip
 * @property int $login_attempts
 * @property Carbon|null $locked_until
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Role> $roles
 * @property-read Collection<int, EmailVerificationToken> $emailVerificationTokens
 */
class User extends Authenticatable implements QrCodeable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'phone',
        'password',
        'user_avatar',
        'image_qr',
        'is_active',
        'google_id',
        'two_factor_enabled',
        'two_factor_secret',
        'email_verified_at',
        'phone_verified_at',
        'last_login_at',
        'last_login_ip',
        'login_attempts',
        'locked_until',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'deleted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'login_attempts' => 'integer',
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'locked_until' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the roles associated with the user.
     *
     * @return BelongsToMany<Role>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withPivot([
                'assigned_at',
                'assigned_by',
                'revoked_at',
                'revoked_by',
                'is_active',
            ])
            ->wherePivotNull('revoked_at')
            ->wherePivotNull('deleted_at')
            ->wherePivot('is_active', true)
            ->where('role.is_active', true);
    }

    /**
     * Get the email verification tokens for the user.
     *
     * @return HasMany<EmailVerificationToken>
     */
    public function emailVerificationTokens(): HasMany
    {
        return $this->hasMany(EmailVerificationToken::class, 'user_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /* =======================================================
     | ACL HELPER METHODS
     |=======================================================*/

    /**
     * Check if the user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->roles->contains('id', $role) || $this->roles->contains('role_name', $role);
    }

    /**
     * Check if the user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles->pluck('id')
            ->merge($this->roles->pluck('role_name'))
            ->intersect($roles)
            ->isNotEmpty();
    }

    /**
     * Check if the user has a specific permission.
     */
    public function canDo(string $permission): bool
    {
        $parts = explode('.', $permission, 2);
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
            [$resource, $action] = $parts;

            $hasExplicitPermission = $this->roles()
                ->whereHas('permissions', function ($query) use ($resource, $action) {
                    $query->where('permissions.resource', $resource)
                        ->where('permissions.action', $action)
                        ->where('permissions.is_active', true);
                })
                ->exists();

            if ($hasExplicitPermission) {
                return true;
            }

            if ($this->hasRole('superadmin')) {
                $superadminHasConfiguredPermissions = PermissionRole::withTrashed()
                    ->whereHas('role', static fn ($query) => $query->where('role_name', 'superadmin'))
                    ->exists();

                $permissionExists = Permission::withTrashed()
                    ->where('resource', $resource)
                    ->where('action', $action)
                    ->exists();

                if (! $superadminHasConfiguredPermissions && ! $permissionExists) {
                    return true;
                }
            }

            return false;
        }

        $hasExplicitByName = $this->roles()
            ->whereHas('permissions', function ($query) use ($permission) {
                $query->where('permissions.permission_name', $permission)
                    ->where('permissions.is_active', true);
            })
            ->exists();

        if ($hasExplicitByName) {
            return true;
        }

        if ($this->hasRole('superadmin')) {
            $superadminHasConfiguredPermissions = PermissionRole::withTrashed()
                ->whereHas('role', static fn ($query) => $query->where('role_name', 'superadmin'))
                ->exists();

            $permissionExists = Permission::withTrashed()
                ->where('permission_name', $permission)
                ->exists();

            if (! $superadminHasConfiguredPermissions && ! $permissionExists) {
                return true;
            }
        }

        return false;
    }

    /* =======================================================
     | SECURITY & ACCOUNT LOGIC
     |=======================================================*/

    /**
     * Check if the user account is currently locked due to too many failed login attempts.
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Check if the user's status is Active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /* =======================================================
     | SCOPES
     |=======================================================*/

    /**
     * Scope a query to only include active users.
     *
     * @param  Builder  $query
     * @return Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /* =======================================================
     | QrCodeable CONTRACT IMPLEMENTATION
     |=======================================================*/

    /**
     * QR code identifier
     */
    public function qrCodeIdentifier(): string
    {
        return (string) $this->id;
    }

    /**
     * QR code payload
     * (URL main route containing username)
     */
    public function qrCodePayload(): string
    {
        $query = http_build_query([
            'uid' => $this->id,
            'username' => $this->username,
        ]);

        if (Route::has('account.index')) {
            return route('account.index').'?'.$query;
        }

        return url('/users/'.$this->id).'?'.$query;
    }

    /**
     * QR code base path
     */
    public function qrCodeBasePath(): string
    {
        return '';
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {});
    }
}

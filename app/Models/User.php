<?php

namespace App\Models;

use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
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
     * Check if the user has a specific active role (always queried fresh against active pivot & active role).
     */
    public function hasRole(string|int $role): bool
    {
        if (! $this->is_active || $this->deleted_at !== null || $this->isLocked()) {
            return false;
        }

        $query = $this->roles();

        return is_int($role) || ctype_digit((string) $role)
            ? $query->where(static fn ($q) => $q->where('role.id', (int) $role)->orWhere('role.role_name', (string) $role))->exists()
            : $query->where('role.role_name', (string) $role)->exists();
    }

    /**
     * Check if the user has any of the given active roles.
     *
     * @param  array<int, string|int>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        if ($roles === [] || ! $this->is_active || $this->deleted_at !== null || $this->isLocked()) {
            return false;
        }

        $ids = array_values(array_map('intval', array_filter($roles, static fn ($r): bool => is_int($r) || ctype_digit((string) $r))));
        $names = array_values(array_map('strval', $roles));

        return $this->roles()
            ->where(static function ($q) use ($ids, $names): void {
                $q->whereIn('role.role_name', $names);
                if ($ids !== []) {
                    $q->orWhereIn('role.id', $ids);
                }
            })
            ->exists();
    }

    /**
     * Check if the user has a specific permission across active roles, active permissions,
     * active permission_models mappings, and active model registry.
     */
    public function canDo(string $permission, ?int $recordId = null): bool
    {
        if (! $this->is_active || $this->deleted_at !== null || $this->isLocked()) {
            return false;
        }

        $parts = explode('.', $permission, 2);
        $isResourceAction = count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '';

        return $isResourceAction
            ? $this->canDoResourceAction($parts[0], $parts[1], $recordId)
            : $this->canDoNamedPermission($permission, $recordId);
    }

    private function canDoResourceAction(string $resource, string $action, ?int $recordId = null): bool
    {
        $authService = app(AdminAuthorizationService::class);
        if (! $authService->isResourceActiveInModelRegistry($resource)) {
            return false;
        }

        $aliases = AdminAuthorizationService::expandResourceAliases($resource);
        $hasExplicit = $this->roles()
            ->whereHas('permissions', static function ($query) use ($aliases, $action, $recordId, $authService): void {
                $query->whereIn('permissions.resource', $aliases)
                    ->where('permissions.action', $action)
                    ->where('permissions.is_active', true);

                $authService->constrainActivePermissionModels($query, $recordId);
            })
            ->exists();

        return $hasExplicit || (
            $this->hasRole('superadmin')
            && ! Permission::withTrashed()
                ->whereIn('resource', $aliases)
                ->where('action', $action)
                ->exists()
        );
    }

    private function canDoNamedPermission(string $permissionName, ?int $recordId = null): bool
    {
        $authService = app(AdminAuthorizationService::class);
        $hasExplicit = $this->roles()
            ->whereHas('permissions', static function ($query) use ($permissionName, $recordId, $authService): void {
                $query->where('permissions.permission_name', $permissionName)
                    ->where('permissions.is_active', true);

                $authService->constrainActivePermissionModels($query, $recordId);
            })
            ->exists();

        return $hasExplicit || (
            $this->hasRole('superadmin')
            && ! Permission::withTrashed()->where('permission_name', $permissionName)->exists()
        );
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
     * QR code payload (uses username as requested)
     */
    public function qrCodePayload(): string
    {
        return (string) $this->username;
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

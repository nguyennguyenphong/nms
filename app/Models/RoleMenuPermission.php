<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoleMenuPermission extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'role_menu_permissions';

    protected $fillable = [
        'role_id',
        'menu_id',
        'can_view',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
            'menu_id' => 'integer',
            'can_view' => 'boolean',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Role, RoleMenuPermission>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * @return BelongsTo<TempleMenu, RoleMenuPermission>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(TempleMenu::class, 'menu_id', 'id');
    }

    /**
     * @return BelongsTo<User, RoleMenuPermission>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, RoleMenuPermission>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}

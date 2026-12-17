<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

/**
 * Class Setting
 *
 * @property int $id
 * @property string $key_name
 * @property string|null $value
 * @property string $type Text, boolean, json, array, integer, select, color, etc.
 * @property array<int, array{value: string, label: string}>|null $options
 * @property string $group_name
 * @property string|null $description
 * @property bool $is_encrypted
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key_name',
        'value',
        'type',
        'options',
        'group_name',
        'description',
        'is_encrypted',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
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
            'options' => 'array',
            'is_encrypted' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the user who initialized this configuration key.
     *
     * @return BelongsTo<User, Setting>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last modified this configuration value.
     *
     * @return BelongsTo<User, Setting>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | DOMAIN LOGIC (Dynamic Data Casting & Crypto-Safe Accessors)
     |=======================================================*/

    /**
     * Runtime Evaluation Mutator: Securely intercept inputs and encrypt if required.
     * Handles complex types conversion natively into strings before persisting.
     */
    public function setValueAttribute(mixed $value): void
    {
        if ($value === null) {
            $this->attributes['value'] = null;

            return;
        }

        // Standardize non-string types to text layout before saving
        $processedValue = match ($this->type) {
            'json', 'array', 'object' => json_encode($value),
            'boolean' => $value ? '1' : '0',
            default => (string) $value,
        };

        // Encrypt on-the-fly if the security flag is enabled
        if ($this->is_encrypted) {
            $processedValue = Crypt::encryptString($processedValue);
        }

        $this->attributes['value'] = $processedValue;
    }

    /**
     * Runtime Evaluation Accessor: Safely decrypt and restore original native types.
     *
     * @return mixed Converted primitive or structured data object
     */
    public function getValueAttribute(?string $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Decrypt dynamically if stored under encryption rules
        try {
            if ($this->is_encrypted) {
                $value = Crypt::decryptString($value);
            }
        } catch (\Exception $e) {
            // Fallback strategy if encryption keys mismatch or payload is corrupted
            return null;
        }

        // Reverse dynamic database string to native PHP strict variables types
        return match ($this->type) {
            'integer', 'int' => (int) $value,
            'float', 'double' => (float) $value,
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'json', 'array' => json_decode($value, true),
            'object' => json_decode($value, false),
            default => $value,
        };
    }
}

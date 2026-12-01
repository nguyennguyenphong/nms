<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class ExportTemplate
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string $type
 * @property string|null $description
 * @property string $html_content
 * @property string|null $css_content
 * @property array $variables
 * @property string $orientation
 * @property string $paper_size
 * @property bool $is_active
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class ExportTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'export_templates';

    protected $fillable = [
        'model_id',
        'code',
        'name',
        'slug',
        'type',
        'description',
        'html_content',
        'css_content',
        'variables',
        'orientation',
        'paper_size',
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
            'model_id' => 'integer',
            'variables' => 'json',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Model::class, 'model_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->name)) {
                $model->slug = generate_unique_slug($model, $model->name);
            }
        });

        static::updating(function (Model $model) {
            if (empty($model->slug) && ! empty($model->name)) {
                $model->slug = generate_unique_slug($model, $model->name);
            }
        });
    }
}

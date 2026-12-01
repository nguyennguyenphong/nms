<?php

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

if (! function_exists('generate_external_code')) {
    function generate_external_code(Model $model, string $column = 'code'): string
    {
        $length = config('external_id.timestamp.random_digits', 3);
        $max = (int) str_repeat('9', $length);
        $modelClass = get_class($model);

        do {
            $timestamp = Carbon::now()->format('YmdHisv');
            $random = str_pad((string) random_int(0, $max), $length, '0', STR_PAD_LEFT);
            $code = $timestamp.$random;
        } while ($modelClass::query()->where($column, $code)->exists());

        return $code;
    }
}

if (! function_exists('generate_unique_slug')) {
    /**
     * Automatically generate a unique slug for the Model.
     * Safely considers soft-deleted records to prevent unique constraint integrity violations in database.
     *
     * @param  Model  $model  Current model instance (e.g., Post::class or $model)
     * @param  string  $source  Source value used to generate the slug (e.g., $model->title)
     * @param  string  $slugColumn  Name of the column storing the slug in the database (default is 'slug')
     */
    function generate_unique_slug(Model $model, string $source, string $slugColumn = 'slug'): string
    {
        $slug = Str::slug($source);
        if ($slug === '') {
            $slug = 'item';
        }
        $originalSlug = $slug;
        $count = 1;

        // Get the Model's class name (e.g., App\Models\Post)
        $modelClass = get_class($model);
        $usesSoftDeletes = in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($modelClass));

        // Check if the slug already exists in the database (including soft-deleted records)
        $buildQuery = function (string $currentSlug) use ($modelClass, $model, $slugColumn, $usesSoftDeletes) {
            $query = $usesSoftDeletes ? $modelClass::withTrashed() : $modelClass::query();
            $query->where($slugColumn, $currentSlug);

            // If the model already exists in the DB (update case), exclude itself
            if ($model->exists && $model->getKey()) {
                $query->where($model->getKeyName(), '!=', $model->getKey());
            }

            return $query;
        };

        while ($buildQuery($slug)->exists()) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }
}

if (! function_exists('format_datetime')) {
    /**
     * Format any date-time value to the standard website datetime format (dd-mm-yyyy HH:mm).
     */
    function format_datetime(\DateTimeInterface|string|null $value, ?string $fallback = '-'): string
    {
        return \App\Helpers\DateTimeHelper::formatDateTime($value, $fallback);
    }
}

if (! function_exists('format_date')) {
    /**
     * Format any date value to the standard website date format (dd-mm-yyyy).
     */
    function format_date(\DateTimeInterface|string|null $value, ?string $fallback = '-'): string
    {
        return \App\Helpers\DateTimeHelper::formatDate($value, $fallback);
    }
}

if (! function_exists('format_time')) {
    /**
     * Format any time value to the standard website time format (HH:mm).
     */
    function format_time(\DateTimeInterface|string|null $value, ?string $fallback = '-'): string
    {
        return \App\Helpers\DateTimeHelper::formatTime($value, $fallback);
    }
}

if (! function_exists('current_datetime')) {
    /**
     * Get current datetime formatted with standard website format (dd-mm-yyyy HH:mm).
     */
    function current_datetime(): string
    {
        return \App\Helpers\DateTimeHelper::currentDateTime();
    }
}

if (! function_exists('format_media_url')) {
    /**
     * Format a media path into a usable URL.
     *
     * @param string|null $path
     * @return string|null
     */
    function format_media_url(?string $path): ?string
    {
        return \App\Helpers\MediaHelper::formatMediaUrl($path);
    }
}

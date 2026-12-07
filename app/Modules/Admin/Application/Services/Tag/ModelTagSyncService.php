<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Tag;

use App\Models\TempleTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ModelTagSyncService
{
    /**
     * Synchronize tags for any Eloquent model with a tags() MorphToMany relation.
     *
     * @param  list<int|string>  $tags
     */
    public function sync(Model $model, array $tags, ?int $actorId = null): void
    {
        if (! method_exists($model, 'tags')) {
            return;
        }

        $tagIds = $this->resolveTagIds($tags, $actorId, true);
        $model->tags()->sync($tagIds);
    }

    /**
     * Compare existing entity tags with incoming tag inputs without mutating the database.
     *
     * @param  list<array{id: int, name: string, slug: string}>  $existingTags
     * @param  list<int|string>|null  $incomingTags
     */
    public function hasChanged(array $existingTags, ?array $incomingTags): bool
    {
        if ($incomingTags === null) {
            return false;
        }

        $existingIds = array_map(
            static fn (array $tag): int => (int) $tag['id'],
            $existingTags,
        );
        sort($existingIds);

        $resolvedIds = $this->resolveTagIds($incomingTags, null, false);
        sort($resolvedIds);

        return $existingIds !== $resolvedIds;
    }

    /**
     * @param  list<int|string>  $tags
     * @return list<int>
     */
    public function resolveTagIds(array $tags, ?int $actorId, bool $createIfMissing): array
    {
        $tagIds = [];

        foreach ($tags as $rawTag) {
            $tagValue = trim((string) $rawTag);
            if ($tagValue === '') {
                continue;
            }

            if (is_numeric($tagValue)) {
                $existing = TempleTag::query()->find((int) $tagValue);
                if ($existing) {
                    $tagIds[] = (int) $existing->id;

                    continue;
                }
            }

            $slug = Str::slug($tagValue);
            $existing = TempleTag::query()
                ->where('name', $tagValue)
                ->when($slug !== '', fn ($query) => $query->orWhere('slug', $slug))
                ->first();

            if ($existing) {
                $tagIds[] = (int) $existing->id;

                continue;
            }

            if ($createIfMissing) {
                $created = TempleTag::query()->create([
                    'name' => mb_substr($tagValue, 0, 100),
                    'slug' => generateSlug(new TempleTag, $tagValue),
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]);
                $tagIds[] = (int) $created->id;
            } else {
                $tagIds[] = -abs(crc32($tagValue));
            }
        }

        return array_values(array_unique($tagIds));
    }
}

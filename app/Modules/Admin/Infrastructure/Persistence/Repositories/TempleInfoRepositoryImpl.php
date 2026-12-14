<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleInfo as TempleInfoModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class TempleInfoRepositoryImpl extends BaseRepository implements TempleInfoRepositoryInterface
{
    protected const CONCURRENCY_MESSAGE = 'The record has been updated by another request. Please reload the page and try again.';

    public function __construct(
        protected TempleInfoModel $model
    ) {}

    /**
     * @return array<int, TempleInfoEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleInfoModel> $models */
        $models = $this->model
            ->with(['creator', 'updater'])
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleInfoModel $model): TempleInfoEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleInfoEntity $entity): TempleInfoEntity
    {
        $payload = [
            ...$this->extractCommonAttributes($entity),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        $model = $this->model->create($payload);
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleInfoEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleInfo not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleInfoEntity $entity): TempleInfoEntity
    {
        // Read the current version using the entity ID for the optimistic-lock check.
        $record = $this->model->query()
            ->select(['id', 'version'])
            ->where('id', $entity->getId())
            ->first();

        if ($record === null) {
            throw new NotFoundException('TempleInfo not found with ID: '.$entity->getId());
        }

        $internalId = $record->id;
        $dbVersion = (int) $record->version;
        $expectedVersion = $entity->getVersion();

        // Perform optimistic lock check
        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        // Perform update using the internal ID, incrementing the version atomically
        $updatedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
                ...$this->extractCommonAttributes($entity),
                'updated_by' => $entity->getUpdatedBy(),
                'version' => $expectedVersion + 1,
                'updated_at' => now(),
            ]);

        if ($updatedRows === 0) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        // Retrieve the updated model by internal ID
        $updatedModel = $this->model->query()->with(['creator', 'updater'])->findOrFail($internalId);

        return $this->mapToEntity($updatedModel);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleInfo with identifier not found');
        }

        return true;
    }

    public function get(): ?TempleInfoEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function hasRecord(): bool
    {
        return $this->model->query()->exists();
    }

    public function hasContactInformation(): bool
    {
        return $this->model->query()
            ->whereNotNull('phone')
            ->orWhereNotNull('email')
            ->orWhereNotNull('contact_person')
            ->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function extractCommonAttributes(TempleInfoEntity $entity): array
    {
        return [
            'slug' => $entity->getSlug(),
            'name' => $entity->getName(),
            'address' => $entity->getAddress(),
            'founding_year' => $entity->getFoundingYear(),
            'description' => $entity->getDescription(),
            'history' => $entity->getHistory(),
            'open_hours' => $entity->getOpenHours(),
            'close_hours' => $entity->getCloseHours(),
            'phone' => $entity->getPhone(),
            'email' => $entity->getEmail(),
            'logo' => $entity->getLogo(),
            'slogan' => $entity->getSlogan(),
            'contact_person' => $entity->getContactPerson(),
            'facebook_url' => $entity->getFacebookUrl(),
            'youtube_url' => $entity->getYoutubeUrl(),
            'tiktok_url' => $entity->getTikTokUrl(),
            'zalo_url' => $entity->getZaloUrl(),
            'map_embedded' => $entity->getMapEmbedded(),
            'map_longitude' => $entity->getMapLongitude(),
            'map_latitude' => $entity->getMapLatitude(),
            'future_direction_title' => $entity->getFutureDirectionTitle(),
            'orientation_content' => $entity->getOrientationContent(),
            'orientation_slogan' => $entity->getOrientationSlogan(),
            'bank_account_name' => $entity->getBankAccountName(),
            'bank_account_number' => $entity->getBankAccountNumber(),
            'bank_name' => $entity->getBankName(),
            'tax_code' => $entity->getTaxCode(),
        ];
    }

    private function mapToEntity(TempleInfoModel $model): TempleInfoEntity
    {
        return new TempleInfoEntity(
            id: $model->id,
            slug: $model->slug,
            name: $model->name,
            address: $model->address,
            founding_year: $model->founding_year,
            description: $model->description,
            history: $model->history,
            open_hours: $model->open_hours,
            close_hours: $model->close_hours,
            phone: $model->phone,
            email: $model->email,
            logo: $model->logo,
            slogan: $model->slogan,
            contact_person: $model->contact_person,
            facebook_url: $model->facebook_url,
            youtube_url: $model->youtube_url,
            tiktok_url: $model->tiktok_url,
            zalo_url: $model->zalo_url,
            map_embedded: $model->map_embedded,
            map_longitude: $model->map_longitude,
            map_latitude: $model->map_latitude,
            future_direction_title: $model->future_direction_title,
            orientation_content: $model->orientation_content,
            orientation_slogan: $model->orientation_slogan,
            bank_account_name: $model->bank_account_name,
            bank_account_number: $model->bank_account_number,
            bank_name: $model->bank_name,
            tax_code: $model->tax_code,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator->username ?? null,
            updated_name: $model->updater->username ?? null,
        );
    }
}

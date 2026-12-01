<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleInfo as TempleInfoModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleInfo;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class TempleInfoRepositoryImpl implements TempleInfoRepositoryInterface
{
    protected TempleInfoModel $model;

    public function __construct(TempleInfoModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleInfoEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleInfoModel> $models */
        $models = $this->model
            ->with(['creator', 'updater'])
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleInfoModel $model): TempleInfoEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleInfoEntity $entity): TempleInfoEntity
    {
        $model = $this->model->create([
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
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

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
            ->firstOrFail();

        if ($record === null) {
            throw new NotFoundException('TempleInfo not found with ID: '.$entity->getId());
        }

        $internalId = $record->id;
        $dbVersion = (int) $record->version;
        $expectedVersion = $entity->getVersion();

        // Perform optimistic lock check
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        // Perform update using the internal ID, incrementing the version atomically
        $updatedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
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
                'updated_by' => $entity->getUpdatedBy(),
                'version' => $expectedVersion + 1,
                'updated_at' => now(),
            ]);

        if ($updatedRows === 0) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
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

    private function mapToEntity(TempleInfoModel $m): TempleInfoEntity
    {
        return new TempleInfoEntity(
            id: $m->id,
            slug: $m->slug,
            name: $m->name,
            address: $m->address,
            founding_year: $m->founding_year,
            description: $m->description,
            history: $m->history,
            open_hours: $m->open_hours,
            close_hours: $m->close_hours,
            phone: $m->phone,
            email: $m->email,
            logo: $m->logo,
            slogan: $m->slogan,
            contact_person: $m->contact_person,
            facebook_url: $m->facebook_url,
            youtube_url: $m->youtube_url,
            tiktok_url: $m->tiktok_url,
            zalo_url: $m->zalo_url,
            map_embedded: $m->map_embedded,
            map_longitude: $m->map_longitude,
            map_latitude: $m->map_latitude,
            future_direction_title: $m->future_direction_title,
            orientation_content: $m->orientation_content,
            orientation_slogan: $m->orientation_slogan,
            bank_account_name: $m->bank_account_name,
            bank_account_number: $m->bank_account_number,
            bank_name: $m->bank_name,
            tax_code: $m->tax_code,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->username ?? null,
            updated_name: $m->updater->username ?? null,
        );
    }

    public function get(): ?TempleInfo
    {
        $m = $this->model->query()->with(['creator', 'updater'])->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function hasRecord(): bool
    {
        return $this->model->query()->exists();
    }
}

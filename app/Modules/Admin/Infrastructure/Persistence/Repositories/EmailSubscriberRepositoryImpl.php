<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\EmailSubscriber as EmailSubscriberModel;
use App\Modules\Admin\Application\Contracts\Repositories\EmailSubscriberRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EmailSubscriberRepositoryImpl extends BaseRepository implements EmailSubscriberRepositoryInterface
{
    protected EmailSubscriberModel $model;

    public function __construct(EmailSubscriberModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, EmailSubscriberEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, EmailSubscriberModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (EmailSubscriberModel $model): EmailSubscriberEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        $model = $this->model->create([
            'email' => $entity->getEmail(),
            'name' => $entity->getName(),
            'phone' => $entity->getPhone(),
            'buddhist_id' => $entity->getBuddhistId(),
            'user_id' => $entity->getUserId(),
            'subscription_type' => $entity->getSubscriptionType(),
            'frequency' => $entity->getFrequency(),
            'status' => $entity->getStatus(),
            'verification_token' => $entity->getVerificationToken(),
            'unsubscribe_token' => $entity->getUnsubscribeToken(),
            'verified_at' => $entity->getVerifiedAt()?->toDateTimeString(),
            'last_sent_at' => $entity->getLastSentAt()?->toDateTimeString(),
            'subscribed_at' => $entity->getSubscribedAt()?->toDateTimeString(),
            'unsubscribed_at' => $entity->getUnsubscribedAt()?->toDateTimeString(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): EmailSubscriberEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('EmailSubscriber not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'email' => $entity->getEmail(),
            'name' => $entity->getName(),
            'phone' => $entity->getPhone(),
            'buddhist_id' => $entity->getBuddhistId(),
            'user_id' => $entity->getUserId(),
            'subscription_type' => $entity->getSubscriptionType(),
            'frequency' => $entity->getFrequency(),
            'status' => $entity->getStatus(),
            'verification_token' => $entity->getVerificationToken(),
            'unsubscribe_token' => $entity->getUnsubscribeToken(),
            'verified_at' => $entity->getVerifiedAt()?->toDateTimeString(),
            'last_sent_at' => $entity->getLastSentAt()?->toDateTimeString(),
            'subscribed_at' => $entity->getSubscribedAt()?->toDateTimeString(),
            'unsubscribed_at' => $entity->getUnsubscribedAt()?->toDateTimeString(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('EmailSubscriber with identifier not found');
        }

        return true;
    }

    private function mapToEntity(EmailSubscriberModel $model): EmailSubscriberEntity
    {
        return new EmailSubscriberEntity(
            id: $model->id,
            email: $model->email,
            name: $model->name,
            phone: $model->phone,
            buddhistId: $model->buddhist_id,
            userId: $model->user_id,
            subscriptionType: $model->subscription_type,
            frequency: $model->frequency,
            status: $model->status,
            verificationToken: $model->verification_token,
            verifiedAt: $this->parseCarbon($model->verified_at),
            lastSentAt: $this->parseCarbon($model->last_sent_at),
            subscribedAt: $this->parseCarbon($model->subscribed_at),
            unsubscribedAt: $this->parseCarbon($model->unsubscribed_at),
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->username ?? $model->creator?->name ?? null,
            updatedName: $model->updater?->username ?? $model->updater?->name ?? null,
            unsubscribeToken: $model->unsubscribe_token
        );
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, EmailSubscriberEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(email) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(phone) like ?', [$likePattern]);
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'email',
            'name',
            'phone',
            'subscription_type',
            'frequency',
            'status',
            'subscribed_at',
            'verified_at',
            'last_sent_at',
            'unsubscribed_at',
            'created_at',
            'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (EmailSubscriberModel $model): EmailSubscriberEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{active: int, unsubscribed: int, pending: int, total: int, deleted: int}
     */
    public function getCounts(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw("
                SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as total,
                SUM(CASE WHEN deleted_at IS NULL AND status IN ('active', 'verified') THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN deleted_at IS NULL AND status = 'unsubscribed' THEN 1 ELSE 0 END) as unsubscribed,
                SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as deleted
            ")
            ->first();

        $total = (int) ($row?->total ?? 0);
        $active = (int) ($row?->active ?? 0);
        $unsubscribed = (int) ($row?->unsubscribed ?? 0);
        $pending = max(0, $total - $active - $unsubscribed);
        $deleted = (int) ($row?->deleted ?? 0);

        return [
            'active' => $active,
            'unsubscribed' => $unsubscribed,
            'pending' => $pending,
            'total' => $total,
            'deleted' => $deleted,
        ];
    }
}

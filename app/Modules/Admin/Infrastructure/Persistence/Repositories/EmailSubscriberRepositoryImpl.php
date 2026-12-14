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
            'verified_at' => $entity->getVerifiedAt()?->toDateString(),
            'last_sent_at' => $entity->getLastSentAt()?->toDateString(),
            'subscribed_at' => $entity->getSubscribedAt()?->toDateString(),
            'unsubscribed_at' => $entity->getUnsubscribedAt()?->toDateString(),
        ]);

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
            'verified_at' => $entity->getVerifiedAt()?->toDateString(),
            'last_sent_at' => $entity->getLastSentAt()?->toDateString(),
            'subscribed_at' => $entity->getSubscribedAt()?->toDateString(),
            'unsubscribed_at' => $entity->getUnsubscribedAt()?->toDateString(),
        ]);
        $model->save();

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
            buddhist_id: $model->buddhist_id,
            user_id: $model->user_id,
            subscription_type: $model->subscription_type,
            frequency: $model->frequency,
            status: $model->status,
            verification_token: $model->verification_token,
            verified_at: $this->parseCarbon($model->verified_at),
            last_sent_at: $this->parseCarbon($model->last_sent_at),
            subscribed_at: $this->parseCarbon($model->subscribed_at),
            unsubscribed_at: $this->parseCarbon($model->unsubscribed_at),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? null,
            updated_name: $model->updater?->username ?? null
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
            $search = $filters['search'];
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'email', 'name', 'phone', 'subscription_type', 'frequency', 'status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (EmailSubscriberModel $model): EmailSubscriberEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{active: int, unsubscribed: int, pending: int, total: int}
     */
    public function getCounts(): array
    {
        $active = $this->model->query()->whereIn('status', ['active', 'verified'])->count();
        $unsubscribed = $this->model->query()->where('status', 'unsubscribed')->count();
        $total = $this->model->query()->count();
        $pending = $total - $active - $unsubscribed;

        return [
            'active' => $active,
            'unsubscribed' => $unsubscribed,
            'pending' => $pending,
            'total' => $total,
        ];
    }
}

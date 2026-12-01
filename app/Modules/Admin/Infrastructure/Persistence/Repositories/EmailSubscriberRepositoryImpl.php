<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\EmailSubscriber as EmailSubscriberModel;
use App\Modules\Admin\Application\Contracts\Repositories\EmailSubscriberRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EmailSubscriberRepositoryImpl implements EmailSubscriberRepositoryInterface
{
    protected EmailSubscriberModel $model;

    public function __construct(EmailSubscriberModel $model)
    {
        $this->model = $model;
    }

    /** @return EmailSubscriberEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, EmailSubscriberModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (EmailSubscriberModel $model): EmailSubscriberEntity =>
                $this->mapToEntity($model)
            )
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

    private function mapToEntity(EmailSubscriberModel $m): EmailSubscriberEntity
    {
        return new EmailSubscriberEntity(
            id: $m->id,
            email: $m->email,
            name: $m->name,
            phone: $m->phone,
            buddhist_id: $m->buddhist_id,
            user_id: $m->user_id,
            subscription_type: $m->subscription_type,
            frequency: $m->frequency,
            status: $m->status,
            verification_token: $m->verification_token,
            verified_at: $m->verified_at ? Carbon::parse($m->verified_at) : null,
            last_sent_at: $m->last_sent_at ? Carbon::parse($m->last_sent_at) : null,
            subscribed_at: $m->subscribed_at ? Carbon::parse($m->subscribed_at) : null,
            unsubscribed_at: $m->unsubscribed_at ? Carbon::parse($m->unsubscribed_at) : null,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? null,
            updated_name: $m->updater?->username ?? null
        );
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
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
            'id', 'id', 'email', 'name', 'phone', 'subscription_type', 'frequency', 'status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (EmailSubscriberModel $m) => $this->mapToEntity($m));
    }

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

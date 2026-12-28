<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Faq;

use App\Helpers\DateTimeHelper;
use App\Models\Faq;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Contracts\Repositories\FaqRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use App\Modules\Admin\Domain\Enums\FaqCategory;
use App\Modules\Admin\Infrastructure\Mail\FaqAnsweredMail;
use App\Modules\User\Application\Services\Faq\FaqDisplayService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FaqService extends BaseService
{
    public function __construct(
        protected FaqRepositoryInterface $repository,
        private readonly FaqDisplayService $faqDisplayService,
    ) {}

    /** @return array<int, FaqEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(FaqEntity $entity): FaqEntity
    {
        return $this->transaction(fn (): FaqEntity => $this->repository->create($entity));
    }

    public function findById(int $id): FaqEntity
    {
        return $this->repository->findById($id);
    }

    public function update(FaqEntity $entity): FaqEntity
    {
        return $this->transaction(fn (): FaqEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, perPage: int}  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginateAndFormat(array $filters, callable $applySearch): LengthAwarePaginator
    {
        $query = Faq::query()->with(['creator:id,username', 'updater:id,username', 'answeredBy:id,username']);

        $applySearch($query, $filters['search'], ['question', 'answer', 'category', 'slug', 'asker_name', 'asker_email']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderByDesc('id');

        return $query->paginate($filters['perPage'])
            ->through(fn (Faq $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int, deleted: int}
     */
    public function stats(): array
    {
        $counts = Faq::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true AND show_on_website = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $active = (int) ($counts?->active_count ?? 0);
        $deleted = (int) Faq::onlyTrashed()->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
            'deleted' => $deleted,
        ];
    }

    public function findRecord(int $id, bool $withRelations = false): ?Faq
    {
        /** @var Builder<Faq> $query */
        $query = Faq::query();

        if ($withRelations) {
            $query->with(['creator:id,username', 'updater:id,username', 'answeredBy:id,username']);
        }

        return $query->whereKey($id)->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeRecord(array $data, ?int $adminId): Faq
    {
        return DB::transaction(function () use ($data, $adminId): Faq {
            $trashed = Faq::withTrashed()
                ->where('slug', $data['slug'])
                ->whereNotNull('deleted_at')
                ->lockForUpdate()
                ->first();

            $record = $trashed ?? new Faq;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $record->created_by = $adminId;
            }

            $record->fill($data);
            $hasAnswer = is_string($record->answer) && trim($record->answer) !== '';
            if ($hasAnswer) {
                $record->answered_at = now();
                $record->answered_by = $adminId;
            }
            $record->updated_by = $adminId;
            $record->save();

            DB::afterCommit(function () use ($record, $hasAnswer): void {
                $this->faqDisplayService->clearCache();
                if ($hasAnswer) {
                    $this->dispatchAnswerEmailIfNeeded($record);
                }
            });

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRecord(Faq $record, array $data, ?int $adminId): bool
    {
        $previousAnswer = trim((string) ($record->answer ?? ''));
        $record->fill($data);
        if (! $record->isDirty()) {
            return false;
        }

        $nextAnswer = trim((string) ($record->answer ?? ''));
        $answerChanged = $nextAnswer !== '' && $nextAnswer !== $previousAnswer;

        DB::transaction(function () use ($record, $adminId, $answerChanged): void {
            if ($answerChanged) {
                $record->answered_at = now();
                $record->answered_by = $adminId;
            }
            $record->updated_by = $adminId;
            $record->save();

            DB::afterCommit(function () use ($record, $answerChanged): void {
                $this->faqDisplayService->clearCache();
                $shouldNotify = $answerChanged || ($record->email_sent_at === null && trim((string) ($record->answer ?? '')) !== '');
                if ($shouldNotify) {
                    $this->dispatchAnswerEmailIfNeeded($record);
                }
            });
        });

        return true;
    }

    public function deleteRecord(Faq $record, ?int $adminId): void
    {
        DB::transaction(function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();

            DB::afterCommit(fn () => $this->faqDisplayService->clearCache());
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return [
            'categoryOptions' => FaqCategory::toSelectOptions(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(Faq $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'category' => $record->category,
            'question' => $record->question,
            'answer' => $record->answer,
            'asker_name' => $record->asker_name,
            'asker_email' => $record->asker_email,
            'is_featured' => (bool) $record->is_featured,
            'show_on_website' => (bool) $record->show_on_website,
            'send_email_on_answer' => (bool) $record->send_email_on_answer,
            'is_active' => (bool) $record->is_active,
            'display_order' => (int) ($record->display_order ?? 0),
            'answered_at' => DateTimeHelper::formatNullableDateTime($record->answered_at),
            'email_sent_at' => DateTimeHelper::formatNullableDateTime($record->email_sent_at),
            'answered_by_name' => $record->answeredBy?->username,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.faqs.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.faqs.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }

    private function dispatchAnswerEmailIfNeeded(Faq $record): void
    {
        if (! $record->send_email_on_answer || empty($record->asker_email) || empty($record->answer)) {
            return;
        }

        try {
            $templeName = (string) (TempleInfo::query()->value('name') ?: config('app.name', 'Tự Viện'));
            Mail::to($record->asker_email)->queue(new FaqAnsweredMail($record, $templeName));
            $record->forceFill(['email_sent_at' => now()])->saveQuietly();
        } catch (\Throwable $e) {
            Log::warning('Failed to queue FAQ answer email', [
                'faq_id' => $record->id,
                'exception' => $e->getMessage(),
            ]);
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Setting;

use App\Helpers\DateTimeHelper;
use App\Models\Setting;
use App\Modules\Admin\Presentation\Http\Requests\Setting\SettingRequest;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SORT_COLUMN_MAP = [
        'keyName' => 'key_name',
        'key_name' => 'key_name',
        'groupName' => 'group_name',
        'group_name' => 'group_name',
        'type' => 'type',
        'isEncrypted' => 'is_encrypted',
        'is_encrypted' => 'is_encrypted',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);

        $query = Setting::query()
            ->with(['creator:id,username', 'updater:id,username']);

        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(static function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(key_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(group_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(type) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(COALESCE(description, \'\')) like ?', [$likePattern]);
            });
        }

        if ($filters['groupName'] !== null) {
            $query->where('group_name', $filters['groupName']);
        }

        if ($filters['type'] !== null) {
            $query->where('type', $filters['type']);
        }

        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $settings = $query->paginate($filters['per_page'])
            ->through(fn (Setting $setting): array => $this->formatSetting($setting));

        $counts = Setting::query()
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_encrypted = true THEN 1 ELSE 0 END) as encrypted_count, '
                .'SUM(CASE WHEN is_encrypted = false THEN 1 ELSE 0 END) as plain_count, '
                .'COUNT(DISTINCT group_name) as groups_count'
            )
            ->first();

        return Inertia::render('admin/setting/index', [
            'settings' => $settings,
            'filters' => [
                'search' => $filters['search'],
                'groupName' => $filters['groupName'],
                'type' => $filters['type'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalSettings' => (int) ($counts?->total ?? 0),
            'encryptedSettings' => (int) ($counts?->encrypted_count ?? 0),
            'plainSettings' => (int) ($counts?->plain_count ?? 0),
            'groupCount' => (int) ($counts?->groups_count ?? 0),
            'groupOptions' => $this->getGroupOptions(),
            'typeOptions' => $this->getTypeOptions(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'index' => route('admin.setting.index'),
                'create' => route('admin.setting.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/setting/create', [
            'groupOptions' => $this->getGroupOptions(),
            'typeOptions' => $this->getTypeOptions(),
            'urls' => [
                'index' => route('admin.setting.index'),
                'store' => route('admin.setting.store'),
            ],
        ]);
    }

    public function store(SettingRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();
            $typedValue = $this->castInputValue($data['value'] ?? null, $data['type']);

            $setting = DB::transaction(function () use ($data, $typedValue, $adminId): Setting {
                $trashed = Setting::withTrashed()
                    ->where('key_name', $data['key_name'])
                    ->whereNotNull('deleted_at')
                    ->first();

                $model = $trashed ?? new Setting;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $model->created_by = $adminId;
                }

                // Set metadata flags before value so Setting::setValueAttribute casts/encrypts accurately
                $model->key_name = $data['key_name'];
                $model->group_name = $data['group_name'];
                $model->type = $data['type'];
                $model->options = $data['options'] ?? null;
                $model->is_encrypted = (bool) $data['is_encrypted'];
                $model->description = $data['description'] ?? null;
                $model->updated_by = $adminId;
                $model->value = $typedValue;
                $model->save();

                return $model;
            });

            $this->clearSettingCache($setting->key_name);

            return redirect()
                ->route('admin.setting.show', ['id' => $setting->id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to create setting', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $setting = Setting::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();

        if ($setting === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/setting/show', [
            'item' => $this->formatSetting($setting),
            'groupOptions' => $this->getGroupOptions(),
            'typeOptions' => $this->getTypeOptions(),
            'urls' => [
                'index' => route('admin.setting.index'),
                'update' => route('admin.setting.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.setting.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $setting = Setting::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();

        if ($setting === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/setting/delete', [
            'item' => $this->formatSetting($setting),
            'urls' => [
                'index' => route('admin.setting.index'),
                'show' => route('admin.setting.show', ['id' => $id]),
                'delete' => route('admin.setting.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(SettingRequest $request, int $id): RedirectResponse
    {
        try {
            $setting = Setting::query()->whereKey($id)->first();
            if ($setting === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            $data = $request->validated();

            $trashedConflict = Setting::withTrashed()
                ->where('key_name', $data['key_name'])
                ->where('id', '!=', $setting->id)
                ->whereNotNull('deleted_at')
                ->exists();

            if ($trashedConflict) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'key_name' => trans('admin.validation.unique'),
                    ]);
            }

            $previousKey = $setting->key_name;
            $wasEncrypted = (bool) $setting->is_encrypted;
            $nextEncrypted = (bool) $data['is_encrypted'];
            $nextType = (string) $data['type'];
            $submittedRaw = $data['value'] ?? null;
            $hasSubmittedValue = $submittedRaw !== null && $submittedRaw !== '';

            // Preserve existing decrypted value if encryption flag toggles without new value
            $existingDecryptedValue = $setting->value;

            $setting->key_name = $data['key_name'];
            $setting->group_name = $data['group_name'];
            $setting->type = $nextType;
            $setting->options = $data['options'] ?? null;
            $setting->is_encrypted = $nextEncrypted;
            $setting->description = $data['description'] ?? null;

            if ($hasSubmittedValue) {
                $setting->value = $this->castInputValue($submittedRaw, $nextType);
            } elseif (! $wasEncrypted && $nextEncrypted) {
                $setting->value = $existingDecryptedValue;
            } elseif ($wasEncrypted && ! $nextEncrypted) {
                $setting->value = $existingDecryptedValue;
            }

            if (! $setting->isDirty()) {
                return redirect()
                    ->route('admin.setting.show', ['id' => $id])
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
            }

            DB::transaction(function () use ($setting): void {
                $setting->updated_by = Auth::guard('admin')->id();
                $setting->save();
            });

            $this->clearSettingCache($previousKey);
            $this->clearSettingCache($setting->key_name);

            return redirect()
                ->route('admin.setting.show', ['id' => $id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.updated'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to update setting', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $setting = Setting::query()->whereKey($id)->first();
            if ($setting === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            $keyName = $setting->key_name;

            DB::transaction(function () use ($setting): void {
                $setting->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $setting->delete();
            });

            $this->clearSettingCache($keyName);

            return redirect()
                ->route('admin.setting.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to delete setting', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    private function castInputValue(?string $rawValue, string $type): mixed
    {
        if ($rawValue === null || $rawValue === '') {
            return null;
        }

        return match ($type) {
            'integer' => (int) $rawValue,
            'float' => (float) $rawValue,
            'boolean' => filter_var($rawValue, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($rawValue, true),
            default => $rawValue,
        };
    }

    private function stringifyValue(Setting $setting): string
    {
        $raw = $setting->getRawOriginal('value');
        if ($raw === null || $raw === '') {
            return '';
        }

        $decoded = $setting->value;
        if ($setting->type === 'json' && is_array($decoded)) {
            $encoded = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            return $encoded !== false ? $encoded : '';
        }

        if ($setting->type === 'boolean') {
            return $decoded ? '1' : '0';
        }

        return is_scalar($decoded) ? (string) $decoded : (string) $raw;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatSetting(Setting $setting): array
    {
        $isEncrypted = (bool) $setting->is_encrypted;
        $rawOriginal = $setting->getRawOriginal('value');
        $hasSecret = $isEncrypted && $rawOriginal !== null && $rawOriginal !== '';
        $plainValue = $isEncrypted ? '' : $this->stringifyValue($setting);

        return [
            'id' => (int) $setting->id,
            'key_name' => $setting->key_name,
            'group_name' => $setting->group_name,
            'type' => $setting->type,
            'options' => is_array($setting->options) ? array_values($setting->options) : [],
            'value' => $plainValue,
            'display_value' => $isEncrypted
                ? ($hasSecret ? trans('admin.setting.maskedValue') : '—')
                : ($plainValue !== '' ? $plainValue : '—'),
            'has_secret' => $hasSecret,
            'description' => $setting->description,
            'is_encrypted' => $isEncrypted,
            'created_at' => DateTimeHelper::formatNullableDateTime($setting->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($setting->updated_at),
            'created_by_name' => $setting->creator?->username,
            'updated_by_name' => $setting->updater?->username,
            'urls' => [
                'show' => route('admin.setting.show', ['id' => $setting->id]),
                'deleteConfirmation' => route('admin.setting.confirmDelete', ['id' => $setting->id]),
            ],
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getGroupOptions(): array
    {
        return array_map(
            static fn (string $group): array => [
                'value' => $group,
                'label' => trans("admin.setting.groups.{$group}"),
            ],
            SettingRequest::VALID_GROUPS,
        );
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getTypeOptions(): array
    {
        return array_map(
            static fn (string $type): array => [
                'value' => $type,
                'label' => trans("admin.setting.types.{$type}"),
            ],
            SettingRequest::VALID_TYPES,
        );
    }

    private function clearSettingCache(string $keyName): void
    {
        app(SystemSettingService::class)->clearCache($keyName);
    }

    /**
     * @return array{
     *     search: ?string,
     *     groupName: ?string,
     *     type: ?string,
     *     sortBy: string,
     *     sortDir: string,
     *     perPage: int,
     *     sort_by: string,
     *     sort_dir: string,
     *     per_page: int,
     *     page: int
     * }
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $rawGroup = $request->query('groupName');
        $groupName = is_string($rawGroup) && trim($rawGroup) !== '' ? trim($rawGroup) : null;

        $rawType = $request->query('type');
        $type = is_string($rawType) && trim($rawType) !== '' ? trim($rawType) : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, self::SORT_COLUMN_MAP)
            ? $requestedSortBy
            : 'updatedAt';
        $sortColumn = self::SORT_COLUMN_MAP[$sortByKey];

        $requestedSortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', 'desc')));
        $sortDir = in_array($requestedSortDir, ['asc', 'desc'], true) ? $requestedSortDir : 'desc';

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', self::PER_PAGE_OPTIONS[0]));
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true) ? $requestedPerPage : self::PER_PAGE_OPTIONS[0];

        return [
            'search' => $search,
            'groupName' => $groupName,
            'type' => $type,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.setting.index')
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }
}

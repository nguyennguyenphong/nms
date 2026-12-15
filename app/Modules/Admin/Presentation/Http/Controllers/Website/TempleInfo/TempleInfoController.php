<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoMediaHelper;
use App\Modules\Admin\Application\UseCases\TempleInfo\CreateTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\GetTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\UpdateTempleInfoUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleInfo\TempleInfoRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleInfo\TempleInfoViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleInfoController extends Controller
{
    public function __construct(
        private readonly CreateTempleInfoUseCase $createTempleInfoUseCase,
        private readonly GetTempleInfoUseCase $getTempleInfoUseCase,
        private readonly UpdateTempleInfoUseCase $updateTempleInfoUseCase,
        private readonly TempleInfoMediaHelper $mediaHelper,
    ) {}

    /**
     * Return directly to a single form. If data is present, display it for updating; if not, display an empty form for creation.
     */
    public function index(): Response
    {
        $entity = $this->getTempleInfoUseCase->execute();
        $templeInfo = $entity ? TempleInfoViewModel::fromEntity($entity) : null;

        return Inertia::render('admin/temple-info/index', [
            'item' => $templeInfo?->toArray(),
            'urls' => [
                'index' => route('admin.temple-info.index'),
                'store' => route('admin.temple-info.store'),
                'update' => $templeInfo
                    ? route('admin.temple-info.update', ['id' => $templeInfo->id])
                    : null,
            ],
        ]);
    }

    /**
     * Handling new creation when there is no system data (the first time you click submit).
     */
    public function store(TempleInfoRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);

        try {
            $this->createTempleInfoUseCase->execute($data);

            return redirect()
                ->route('admin.temple-info.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store temple info', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * Handling updates (Subsequent submit clicks - Use PUT).
     */
    public function update(TempleInfoRequest $request, int $id): RedirectResponse
    {
        $existing = $this->getTempleInfoUseCase->execute();
        $data = $this->mediaHelper->prepareUpdateLogoPayload($request, $existing?->getLogo());

        try {
            $result = $this->updateTempleInfoUseCase->execute($id, $data);

            return redirect()
                ->route('admin.temple-info.index')
                ->with([
                    'type' => $result->isDirty ? 'success' : 'info',
                    'message' => $result->isDirty
                        ? trans('admin.messages.updated')
                        : trans('admin.messages.noChanges'),
                ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            return $this->redirectBackWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update temple info', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->withInput()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function logError(string $message, \Throwable $exception, array $context = []): void
    {
        Log::error($message, [
            ...$context,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}

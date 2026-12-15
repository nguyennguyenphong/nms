<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRule;

use App\Modules\Admin\Application\UseCases\TempleRule\CreateTempleRuleUseCase;
use App\Modules\Admin\Application\UseCases\TempleRule\GetTempleRuleUseCase;
use App\Modules\Admin\Application\UseCases\TempleRule\UpdateTempleRuleUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleRule\TempleRuleRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleRule\TempleRuleViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleRuleController extends Controller
{
    public function __construct(
        private readonly CreateTempleRuleUseCase $createTempleRuleUseCase,
        private readonly GetTempleRuleUseCase $getTempleRuleUseCase,
        private readonly UpdateTempleRuleUseCase $updateTempleRuleUseCase,
    ) {}

    public function index(): Response
    {
        $entity = $this->getTempleRuleUseCase->execute();
        $templeRule = $entity ? TempleRuleViewModel::fromEntity($entity) : null;

        return Inertia::render('admin/temple-rule/index', [
            'item' => $templeRule?->toArray(),
            'urls' => [
                'index' => route('admin.rules.index'),
                'store' => route('admin.rules.store'),
                'update' => $templeRule
                    ? route('admin.rules.update', ['id' => $templeRule->id])
                    : null,
            ],
        ]);
    }

    public function store(TempleRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->createTempleRuleUseCase->execute($data);

            return redirect()
                ->route('admin.rules.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store temple rule', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function update(TempleRuleRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        try {
            $result = $this->updateTempleRuleUseCase->execute($id, $data);

            return redirect()
                ->route('admin.rules.index')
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
            $this->logError('Failed to update temple rule', $exception, ['id' => $id]);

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

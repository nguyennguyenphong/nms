<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\EmailSubscriber;

use App\Modules\Admin\Application\UseCases\EmailSubscriber\CreateEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\DeleteEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetAllEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetEmailSubscriberDetailUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\UpdateEmailSubscriberUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\EmailSubscriber\EmailSubscriberRequest;
use App\Modules\Admin\Presentation\ViewModels\EmailSubscriber\EmailSubscriberViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller for managing Email Subscribers.
 */
class EmailSubscriberController extends Controller
{
    public function __construct(
        protected readonly CreateEmailSubscriberUseCase $createUseCase,
        protected readonly GetAllEmailSubscriberUseCase $getAllUseCase,
        protected readonly GetEmailSubscriberDetailUseCase $getDetailUseCase,
        protected readonly UpdateEmailSubscriberUseCase $updateUseCase,
        protected readonly DeleteEmailSubscriberUseCase $deleteUseCase,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => EmailSubscriberViewModel::fromEntity($entity));
        $counts = $this->getAllUseCase->getCounts();

        return view('pages.admin.email-subscriber.index', [
            'items' => $paginator,
            'totalActive' => $counts['active'],
            'totalPending' => $counts['pending'],
            'totalUnsubscribed' => $counts['unsubscribed'],
            'currentTime' => now()->format('d-m-Y H:i'),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.email-subscriber.create');
    }

    public function store(EmailSubscriberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->route('admin.email-subscriber.index')->with('toast', [
            'type' => 'success',
            'message' => 'Đăng ký nhận tin thành công!',
        ]);
    }

    public function edit(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = EmailSubscriberViewModel::fromEntity($entity);

            return view('pages.admin.email-subscriber.edit', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function update(EmailSubscriberRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->updateUseCase->execute($id, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = EmailSubscriberViewModel::fromEntity($entity);

            return view('pages.admin.email-subscriber.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa đăng ký nhận tin thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }
}

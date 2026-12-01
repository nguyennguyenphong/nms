<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\EmailSubscriber;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\CreateEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\DeleteEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetAllEmailSubscriberUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\GetEmailSubscriberDetailUseCase;
use App\Modules\Admin\Application\UseCases\EmailSubscriber\UpdateEmailSubscriberUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\EmailSubscriber\EmailSubscriberRequest;
use App\Modules\Admin\Presentation\ViewModels\EmailSubscriber\EmailSubscriberViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailSubscriberController extends Controller
{
    protected CreateEmailSubscriberUseCase $createUseCase;

    protected GetAllEmailSubscriberUseCase $getAllUseCase;

    protected GetEmailSubscriberDetailUseCase $getDetailUseCase;

    protected UpdateEmailSubscriberUseCase $updateUseCase;

    protected DeleteEmailSubscriberUseCase $deleteUseCase;

    public function __construct(
        CreateEmailSubscriberUseCase $createUseCase,
        GetAllEmailSubscriberUseCase $getAllUseCase,
        GetEmailSubscriberDetailUseCase $getDetailUseCase,
        UpdateEmailSubscriberUseCase $updateUseCase,
        DeleteEmailSubscriberUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($e) => EmailSubscriberViewModel::fromEntity($e));
        $counts = $this->getAllUseCase->getCounts();

        return view('pages.admin.email-subscriber.index', [
            'items' => $paginator,
            'totalActive' => $counts['active'],
            'totalPending' => $counts['pending'],
            'totalUnsubscribed' => $counts['unsubscribed'],
            'currentTime' => now()->format('d-m-Y H:i'),
        ]);
    }

    public function create()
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

    public function edit(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = EmailSubscriberViewModel::fromEntity($entity);

            return view('pages.admin.email-subscriber.edit', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function update(EmailSubscriberRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->updateUseCase->execute($code, $data);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function confirmDelete(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = EmailSubscriberViewModel::fromEntity($entity);

            return view('pages.admin.email-subscriber.delete', [
                'item' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa đăng ký nhận tin thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.email-subscriber.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }
    }
}

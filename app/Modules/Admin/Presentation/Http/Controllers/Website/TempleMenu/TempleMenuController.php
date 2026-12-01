<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMenu;

use App\Modules\Admin\Application\UseCases\TempleMenu\CreateTempleMenuUseCase;
use App\Modules\Admin\Application\UseCases\TempleMenu\DeleteTempleMenuUseCase;
use App\Modules\Admin\Application\UseCases\TempleMenu\GetAllTempleMenuUseCase;
use App\Modules\Admin\Application\UseCases\TempleMenu\GetTempleMenuDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleMenu\UpdateTempleMenuUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleMenu\TempleMenuRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleMenu\TempleMenuViewModel;
use App\Http\Controllers\Controller;
use App\Models\TempleMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TempleMenuController extends Controller
{
    protected CreateTempleMenuUseCase $createUseCase;

    protected GetAllTempleMenuUseCase $getAllUseCase;

    protected GetTempleMenuDetailUseCase $getDetailUseCase;

    protected UpdateTempleMenuUseCase $updateUseCase;

    protected DeleteTempleMenuUseCase $deleteUseCase;

    public function __construct(
        CreateTempleMenuUseCase $createUseCase,
        GetAllTempleMenuUseCase $getAllUseCase,
        GetTempleMenuDetailUseCase $getDetailUseCase,
        UpdateTempleMenuUseCase $updateUseCase,
        DeleteTempleMenuUseCase $deleteUseCase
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
            'sort_by' => $request->query('sort_by', 'display_order'),
            'sort_dir' => $request->query('sort_dir', 'asc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($e) => TempleMenuViewModel::fromEntity($e));

        return view('pages.admin.temple-menu.index', [
            'items' => $paginator,
        ]);
    }

    public function create()
    {
        $parentMenus = TempleMenu::where('guard_name', 'admin')
            ->orderBy('display_order', 'asc')
            ->get();

        return view('pages.admin.temple-menu.create', [
            'parentMenus' => $parentMenus,
        ]);
    }

    public function store(TempleMenuRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = TempleMenuViewModel::fromEntity($entity);

        $parentMenus = TempleMenu::where('guard_name', 'admin')
            ->where('code', '!=', $code)
            ->orderBy('display_order', 'asc')
            ->get();

        return view('pages.admin.temple-menu.show', [
            'item' => $viewModel,
            'parentMenus' => $parentMenus,
        ]);
    }

    public function update(TempleMenuRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($code, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(string $code): RedirectResponse
    {
        $this->deleteUseCase->execute($code);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}

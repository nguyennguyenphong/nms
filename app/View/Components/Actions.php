<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Actions extends Component
{
    public function __construct(
        public string $variant = 'bar',
        public bool $spacer = true,
        public bool $showBack = true,
        public ?string $backUrl = null,
        public string $backText = 'Quay lại',
        public string $backIcon = 'bi bi-chevron-left',
        public bool $showSave = true,
        public string $saveText = 'Lưu thông tin',
        public string $saveIcon = 'bi bi-floppy',
        public string $saveType = 'submit',
        public ?string $saveForm = null,
        public bool $saveDisabled = false,
        public bool $showExport = false,
        public string $exportText = 'Xuất / In',
        public string $exportIcon = 'bi bi-printer',
        public ?string $exportUrl = null,
        public array $exportItems = [],
        public bool $isPrint = false,
        public bool $showDelete = false,
        public string $deleteText = 'Xóa',
        public string $deleteIcon = 'bi bi-trash3',
        public ?string $deleteUrl = null,
        public ?string $deleteModal = null,
        public bool $deleteDisabled = false,
        public bool $showUp = true,
        public string $upText = 'Lên đầu trang',
        public string $upIcon = 'bi bi-chevron-up',
        public bool $showPreference = false,
        public string $preferenceText = 'Dữ liệu tham chiếu',
        public string $preferenceIcon = 'bi bi-diagram-3',
        public ?string $preferenceModal = null,
        public string $preferenceTitle = 'Dữ liệu tham chiếu',
        public array $preferenceItems = []
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.actions');
    }
}

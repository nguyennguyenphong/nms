<?php

namespace App\Admin\Exceptions;

class Handler
{
    public function register(): void
    {
        $this->renderable(function (BusinessException $e, $request) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ]);
        });

        $this->renderable(function (NotFoundException $e, $request) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy dữ liệu',
            ]);
        });
    }
}

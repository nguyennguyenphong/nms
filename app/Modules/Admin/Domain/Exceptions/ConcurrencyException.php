<?php

namespace App\Modules\Admin\Domain\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Class ConcurrencyException
 *
 * Thrown when an optimistic locking collision is detected during update operations.
 */
class ConcurrencyException extends Exception
{
    /**
     * Get the HTTP status code for this exception.
     */
    public function getStatusCode(): int
    {
        return 409;
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  Request  $request
     * @return Response|RedirectResponse|JsonResponse
     */
    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->getMessage(),
            ], 409);
        }

        return redirect()->back()
            ->withInput()
            ->with('toast', [
                'type' => 'error',
                'message' => $this->getMessage(),
            ]);
    }
}

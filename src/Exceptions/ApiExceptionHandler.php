<?php

namespace Sharey1332\ApiToolkit\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Sharey1332\ApiToolkit\Facades\ApiResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

trait ApiExceptionHandler
{
    public function renderApiException(Throwable $e)
    {
        if ($e instanceof ValidationException) {
            return ApiResponse::validationError($e->errors());
        }

        if ($e instanceof AuthenticationException) {
            return ApiResponse::unauthorized($e->getMessage() ?: 'Unauthenticated');
        }

        if ($e instanceof ModelNotFoundException) {
            $model = class_basename($e->getModel());
            return ApiResponse::notFound("{$model} not found");
        }

        if ($e instanceof NotFoundHttpException) {
            return ApiResponse::notFound('Route not found');
        }

        if ($e instanceof HttpException) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }

        if (config('app.debug')) {
            return ApiResponse::error($e->getMessage(), 500, [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => collect($e->getTrace())->take(5)->toArray(),
            ]);
        }

        return ApiResponse::error('Server error', 500);
    }
}

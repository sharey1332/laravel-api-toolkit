<?php

namespace Sharey1332\ApiToolkit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Http\JsonResponse success(mixed $data = null, string $message = 'Success', int $code = 200)
 * @method static \Illuminate\Http\JsonResponse error(string $message = 'Error', int $code = 400, mixed $errors = null)
 * @method static \Illuminate\Http\JsonResponse paginate(\Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Pagination\CursorPaginator $paginator, string $message = 'Success')
 * @method static \Illuminate\Http\JsonResponse notFound(string $message = 'Resource not found')
 * @method static \Illuminate\Http\JsonResponse unauthorized(string $message = 'Unauthorized')
 * @method static \Illuminate\Http\JsonResponse forbidden(string $message = 'Forbidden')
 * @method static \Illuminate\Http\JsonResponse validationError(array $errors, string $message = 'Validation failed')
 */
class ApiResponse extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'api-response';
    }
}

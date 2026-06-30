<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Laravel\Lumen\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        ValidationException::class,
    ];

    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Always render API errors as JSON.
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ValidationException) {
            return $this->json('The given data was invalid.', 422, $exception->errors());
        }

        if ($exception instanceof ModelNotFoundException) {
            return $this->json('Resource not found.', 404);
        }

        if ($exception instanceof NotFoundHttpException) {
            return $this->json('Endpoint not found.', 404);
        }

        if ($exception instanceof AuthenticationException) {
            return $this->json('Unauthenticated.', 401);
        }

        if ($exception instanceof AuthorizationException) {
            return $this->json($exception->getMessage() ?: 'This action is unauthorized.', 403);
        }

        if ($exception instanceof HttpException) {
            return $this->json($exception->getMessage() ?: 'HTTP error.', $exception->getStatusCode());
        }

        $status = 500;
        $message = config('app.debug')
            ? $exception->getMessage()
            : 'Server error.';

        $payload = ['message' => $message, 'errors' => (object) []];

        if (config('app.debug')) {
            $payload['exception'] = get_class($exception);
            $payload['file'] = $exception->getFile().':'.$exception->getLine();
        }

        return new JsonResponse($payload, $status);
    }

    private function json(string $message, int $status, array $errors = []): JsonResponse
    {
        return new JsonResponse([
            'message' => $message,
            'errors' => (object) $errors,
        ], $status);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class Controller extends BaseController
{
    /**
     * Standard success envelope.
     */
    protected function ok($data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function created($data = null, string $message = 'Created'): JsonResponse
    {
        return $this->ok($data, $message, 201);
    }

    protected function fail(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    /**
     * Wrap a length-aware paginator into a consistent envelope.
     */
    protected function paginated($paginator, string $message = 'OK'): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * Record an admin action into the audit trail.
     */
    protected function activity(Request $request, string $action, $subject = null, ?string $description = null): void
    {
        ActivityLog::create([
            'user_id' => optional($request->user())->id,
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject->id ?? null,
            'description' => $description,
            'ip' => $request->ip(),
        ]);
    }

    /**
     * Clamp a requested page size to a safe range.
     */
    protected function perPage(Request $request, int $default = 15, int $max = 100): int
    {
        return min(max((int) $request->query('per_page', $default), 1), $max);
    }
}

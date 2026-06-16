<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Shared\Http\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

abstract class AssessmentsController extends ApiController
{
    /**
     * @param  array<string, mixed>|list<mixed>|null  $data
     * @param  array<string, mixed>  $meta
     */
    protected function success(mixed $data = null, string $message = 'Success', int $status = 200, array $meta = []): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }
}

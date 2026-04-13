<?php

namespace Morcen\Omni\Http\Controllers\Routes;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;

class RoutesCacheController
{
    public function cache(): JsonResponse
    {
        try {
            $exitCode = Artisan::call('route:cache');

            return response()->json([
                'success' => $exitCode === 0,
                'output'  => trim(Artisan::output()),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'output'  => $e->getMessage(),
            ]);
        }
    }

    public function clear(): JsonResponse
    {
        try {
            $exitCode = Artisan::call('route:clear');

            return response()->json([
                'success' => $exitCode === 0,
                'output'  => trim(Artisan::output()),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'output'  => $e->getMessage(),
            ]);
        }
    }
}

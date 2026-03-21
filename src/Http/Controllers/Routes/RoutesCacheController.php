<?php

namespace Morcen\Omni\Http\Controllers\Routes;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;

class RoutesCacheController
{
    public function cache(): JsonResponse
    {
        $exitCode = Artisan::call('route:cache');

        return response()->json([
            'success' => $exitCode === 0,
            'output' => trim(Artisan::output()),
        ]);
    }

    public function clear(): JsonResponse
    {
        $exitCode = Artisan::call('route:clear');

        return response()->json([
            'success' => $exitCode === 0,
            'output' => trim(Artisan::output()),
        ]);
    }
}

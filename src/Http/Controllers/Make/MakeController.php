<?php

namespace Morcen\Omni\Http\Controllers\Make;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class MakeController
{
    public function model(): View
    {
        return view('omni::make.model');
    }

    public function generateModel(Request $request): JsonResponse
    {
        $name = trim($request->input('name', ''));

        if (empty($name)) {
            return response()->json(['success' => false, 'output' => 'Model name is required.']);
        }

        if (! preg_match('/^[A-Za-z_][A-Za-z0-9_\/\\\\]*$/', $name)) {
            return response()->json(['success' => false, 'output' => 'Invalid model name. Use letters, numbers, underscores, and forward slashes only.']);
        }

        $flags = [
            'all'          => '--all',
            'controller'   => '--controller',
            'factory'      => '--factory',
            'force'        => '--force',
            'migration'    => '--migration',
            'morph_pivot'  => '--morph-pivot',
            'policy'       => '--policy',
            'seed'         => '--seed',
            'pivot'        => '--pivot',
            'resource'     => '--resource',
            'api'          => '--api',
            'requests'     => '--requests',
            'test'         => '--test',
            'pest'         => '--pest',
            'phpunit'      => '--phpunit',
        ];

        $args = ['name' => $name];

        foreach ($flags as $input => $flag) {
            if ($request->boolean($input)) {
                $args[$flag] = true;
            }
        }

        try {
            $exitCode = Artisan::call('make:model', $args);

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

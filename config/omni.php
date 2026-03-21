<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Dashboard Path
    |--------------------------------------------------------------------------
    | The URI path at which the Omni dashboard is mounted.
    */
    'path' => env('OMNI_PATH', 'omni'),

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    | Middleware applied to every Omni route group. The package's own
    | authorization gate (viewOmni) is always enforced on top of this.
    |
    | To require authentication: ['web', 'auth']
    */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Enabled
    |--------------------------------------------------------------------------
    | Master switch. Set to false to disable all Omni routes.
    */
    'enabled' => env('OMNI_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    | Toggle individual feature modules.
    */
    'features' => [
        'dashboard' => true,
        'make'      => true,
        'routes'    => true,
        'logs'      => true,
        'queue'     => true,
        'cache'     => true,
        'config'    => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes Feature Options
    |--------------------------------------------------------------------------
    */
    'routes' => [
        'strip_namespace' => 'App\\Http\\Controllers\\',
        'show_vendor_routes' => true,
    ],

];

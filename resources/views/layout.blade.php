<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Omni') — Laravel Omni</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 512 512' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect width='512' height='512' rx='128' fill='%23111827'/%3E%3Ccircle cx='256' cy='256' r='152' stroke='%23CBD5E1' stroke-width='30'/%3E%3Cpath d='M184 205L245 256L184 307' stroke='%2322C55E' stroke-width='28' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M274 314H344' stroke='%2322C55E' stroke-width='28' stroke-linecap='round'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full text-gray-100">
    <div class="min-h-full flex flex-col">
        <header class="bg-gray-900 border-b border-gray-800">
            <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-6 h-14">
                <span class="inline-flex items-center gap-1 font-bold text-white tracking-tight text-lg shrink-0">
                    <svg class="h-8 w-8" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="512" height="512" rx="128" fill="#111827"/>
                        <circle cx="256" cy="256" r="152" stroke="#CBD5E1" stroke-width="30"/>
                        <path d="M184 205L245 256L184 307" stroke="#22C55E" stroke-width="28" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M274 314H344" stroke="#22C55E" stroke-width="28" stroke-linecap="round"/>
                    </svg>
                    <span>Omni</span>
                </span>
                <nav class="flex gap-1">
                    @if(config('omni.features.dashboard', true))
                    <a href="{{ route('omni.dashboard') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.dashboard') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Dashboard
                    </a>
                    @endif
                    @if(config('omni.features.make', true))
                    <a href="{{ route('omni.make.model') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.make.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Make
                    </a>
                    @endif
                    @if(config('omni.features.routes', true))
                    <a href="{{ route('omni.routes.index') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.routes.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Routes
                    </a>
                    @endif
                    @if(config('omni.features.logs', true))
                    <a href="{{ route('omni.logs.index') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.logs.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Logs
                    </a>
                    @endif
                    @if(config('omni.features.queue', true))
                    <a href="{{ route('omni.queue.index') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.queue.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Queue
                    </a>
                    @endif
                    @if(config('omni.features.cache', true))
                    <a href="{{ route('omni.cache.index') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.cache.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Cache
                    </a>
                    @endif
                    @if(config('omni.features.config', true))
                    <a href="{{ route('omni.config.index') }}"
                       class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                              {{ request()->routeIs('omni.config.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        Config
                    </a>
                    @endif
                </nav>
            </div>
        </header>

        <main class="flex-1 max-w-screen-xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>
    </div>
</body>
</html>

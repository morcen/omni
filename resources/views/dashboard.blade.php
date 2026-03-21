@extends('omni::layout')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Page header --}}
    <div>
        <h1 class="text-xl font-semibold text-white">Dashboard</h1>
        <p class="text-sm text-gray-400 mt-0.5">Application overview</p>
    </div>

    {{-- Row 1: Application info --}}
    <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Application</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Name</p>
                <p class="text-sm font-medium text-white">{{ $appInfo['name'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Environment</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold
                    {{ $appInfo['environment'] === 'production' ? 'bg-red-900 text-red-300' : ($appInfo['environment'] === 'local' ? 'bg-green-900 text-green-300' : 'bg-yellow-900 text-yellow-300') }}">
                    {{ $appInfo['environment'] }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Laravel</p>
                <p class="text-sm font-medium text-white">v{{ $appInfo['laravel_version'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">PHP</p>
                <p class="text-sm font-medium text-white">v{{ $appInfo['php_version'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Timezone</p>
                <p class="text-sm font-medium text-white">{{ $appInfo['timezone'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Locale</p>
                <p class="text-sm font-medium text-white">{{ $appInfo['locale'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">URL</p>
                <p class="text-sm font-medium text-white truncate">{{ $appInfo['url'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Debug</p>
                @if($appInfo['debug'])
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-yellow-900 text-yellow-300">On</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-800 text-gray-400">Off</span>
                @endif
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Maintenance</p>
                @if($appInfo['maintenance'])
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-900 text-red-300">Active</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-800 text-gray-400">Off</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Row 2: Cache · Drivers · Database --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Cache Status --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Cache</p>
            <dl class="space-y-2.5">
                @foreach(['config' => 'Config', 'routes' => 'Routes', 'events' => 'Events', 'views' => 'Views'] as $key => $label)
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-gray-400">{{ $label }}</dt>
                    <dd>
                        @if($cacheStatus[$key])
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-green-900 text-green-300">Cached</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-800 text-gray-500">Not cached</span>
                        @endif
                    </dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Active Drivers --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Drivers</p>
            <dl class="space-y-2.5">
                @foreach(['database' => 'Database', 'cache' => 'Cache', 'queue' => 'Queue', 'mail' => 'Mail', 'session' => 'Session', 'log' => 'Log', 'broadcasting' => 'Broadcasting'] as $key => $label)
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-gray-400">{{ $label }}</dt>
                    <dd class="text-sm font-mono text-gray-200">{{ $drivers[$key] ?? '—' }}</dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Database --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Database</p>
            @if($database['available'])
            <dl class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-gray-400">Driver</dt>
                    <dd class="text-sm font-mono text-gray-200">{{ $database['driver'] }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-gray-400">Database</dt>
                    <dd class="text-sm font-mono text-gray-200">{{ $database['database'] }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-gray-400">Tables</dt>
                    <dd class="text-sm font-semibold text-white">{{ $database['table_count'] }}</dd>
                </div>
            </dl>
            @else
            <p class="text-sm text-gray-500">Database unavailable</p>
            @endif
        </div>
    </div>

    {{-- Row 3: Routes · Migrations · Events --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Routes summary --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <div class="flex items-start justify-between mb-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Routes</p>
                @if(config('omni.features.routes', true))
                <a href="{{ route('omni.routes.index') }}" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">View all →</a>
                @endif
            </div>
            <p class="text-3xl font-bold text-white mb-4">{{ $routes['total'] }}</p>
            <div class="flex flex-wrap gap-1.5 mb-4">
                @php
                    $methodColors = ['DELETE'=>'bg-red-900 text-red-300','GET'=>'bg-blue-900 text-blue-300','OPTIONS'=>'bg-purple-900 text-purple-300','PATCH'=>'bg-orange-900 text-orange-300','POST'=>'bg-green-900 text-green-300','PUT'=>'bg-yellow-900 text-yellow-300'];
                @endphp
                @foreach($routes['by_method'] as $method => $count)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold {{ $methodColors[$method] ?? 'bg-gray-800 text-gray-400' }}">
                    {{ $method }} <span class="opacity-75">{{ $count }}</span>
                </span>
                @endforeach
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-gray-500">Route cache</span>
                @if($routes['cached'])
                    <span class="text-green-400">Cached</span>
                @else
                    <span class="text-gray-500">Not cached</span>
                @endif
            </div>
        </div>

        {{-- Migrations --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Migrations</p>
            @if($migrations['repository_exists'])
            <div class="grid grid-cols-3 gap-2 mb-4">
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ $migrations['total'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Total</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-400">{{ $migrations['ran'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Ran</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold {{ $migrations['pending'] > 0 ? 'text-yellow-400' : 'text-gray-400' }}">{{ $migrations['pending'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Pending</p>
                </div>
            </div>
            @if($migrations['pending'] > 0)
            <p class="text-xs text-yellow-400">{{ $migrations['pending'] }} migration(s) pending</p>
            @else
            <p class="text-xs text-green-400">All migrations are up to date</p>
            @endif
            @else
            <div>
                <p class="text-2xl font-bold text-gray-400 mb-1">{{ $migrations['total'] }}</p>
                <p class="text-xs text-gray-500">Total files found</p>
                <p class="text-xs text-yellow-400 mt-3">Migration table not found — run <span class="font-mono">migrate</span></p>
            </div>
            @endif
        </div>

        {{-- Events --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Events</p>
            <div class="grid grid-cols-2 gap-2 mb-4">
                <div>
                    <p class="text-2xl font-bold text-white">{{ $events['event_count'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Events</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ $events['listener_count'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Listeners</p>
                </div>
            </div>
            @if(count($events['events']) > 0)
            <ul class="space-y-1.5">
                @foreach(array_slice($events['events'], 0, 5) as $event)
                <li class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 truncate max-w-[80%]">{{ $event['event'] }}</span>
                    <span class="text-xs text-gray-500">{{ $event['listener_count'] }}</span>
                </li>
                @endforeach
                @if(count($events['events']) > 5)
                <li class="text-xs text-gray-600">+{{ count($events['events']) - 5 }} more</li>
                @endif
            </ul>
            @else
            <p class="text-xs text-gray-500">No events registered</p>
            @endif
        </div>
    </div>

    {{-- Row 4: Scheduled tasks --}}
    <div class="bg-gray-900 border border-gray-800 rounded-lg p-5" x-data="{ expanded: false }">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Scheduled Tasks</p>
                <p class="text-sm text-gray-400 mt-0.5">
                    <span class="text-white font-semibold">{{ $schedule['total'] }}</span> task{{ $schedule['total'] !== 1 ? 's' : '' }} registered
                </p>
            </div>
            @if($schedule['total'] > 3)
            <button @click="expanded = !expanded"
                    class="text-xs text-gray-400 hover:text-white transition-colors px-2 py-1 rounded border border-gray-700 hover:border-gray-600">
                <span x-text="expanded ? 'Show less' : 'Show all'"></span>
            </button>
            @endif
        </div>
        @if($schedule['total'] > 0)
        <div class="space-y-0 divide-y divide-gray-800">
            @foreach($schedule['tasks'] as $index => $task)
            <div class="{{ $index >= 3 ? 'hidden' : '' }} py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1"
                 x-show="{{ $index < 3 ? 'true' : 'expanded' }}"
                 x-cloak="{{ $index >= 3 ? '' : false }}">
                <span class="text-sm text-gray-200 font-mono truncate max-w-xl">{{ $task['description'] }}</span>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="text-xs font-mono text-blue-400">{{ $task['expression'] }}</span>
                    <span class="text-xs text-gray-500">next: {{ $task['next_run'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-sm text-gray-500">No scheduled tasks registered.
            @if(app()->runningInConsole() === false)
            Tasks registered in <span class="font-mono text-gray-400">Console\Kernel</span> are only visible in CLI context.
            @endif
        </p>
        @endif
    </div>

</div>
@endsection

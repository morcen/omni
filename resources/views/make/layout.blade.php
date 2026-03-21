@extends('omni::layout')

@section('content')
<div class="flex gap-6 min-h-[calc(100vh-10rem)]">

    {{-- Sidebar --}}
    <aside class="w-48 shrink-0">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-600 px-3 mb-2">Generators</p>
        <nav class="flex flex-col gap-0.5">
            <a href="{{ route('omni.make.model') }}"
               class="px-3 py-2 rounded text-sm font-medium transition-colors
                      {{ request()->routeIs('omni.make.model') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800/60' }}">
                Model
            </a>
        </nav>
    </aside>

    {{-- Content --}}
    <div class="flex-1 min-w-0">
        @yield('make-content')
    </div>

</div>
@endsection

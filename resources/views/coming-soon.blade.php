@extends('omni::layout')

@section('title', $title)

@section('content')
<div class="flex flex-col items-center justify-center py-24 text-center">
    <div class="w-14 h-14 rounded-full bg-gray-800 flex items-center justify-center mb-6">
        <svg class="w-7 h-7 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
        </svg>
    </div>
    <h1 class="text-xl font-semibold text-white mb-2">{{ $title }}</h1>
    <p class="text-sm text-gray-500 max-w-xs">This feature is coming soon.</p>
</div>
@endsection

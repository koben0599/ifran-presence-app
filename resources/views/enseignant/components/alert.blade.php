
@props(['color' => 'blue', 'title' => '', 'message' => ''])

<div class="bg-{{ $color }}-50 border border-{{ $color }}-200 rounded-lg p-6 mb-6">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <svg class="h-8 w-8 text-{{ $color }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
        </div>
        <div class="ml-3">
            <h3 class="text-lg font-medium text-{{ $color }}-800">{{ $title }}</h3>
            <p class="text-{{ $color }}-700 mt-1">{!! $message !!}</p>
        </div>
    </div>
    @if($slot)
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>


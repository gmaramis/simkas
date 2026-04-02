@props([
    'title',
    'subtitle' => null,
    'icon' => null,
    'gradient' => 'from-purple-600 via-blue-600 to-indigo-600',
    'action' => null
])

<div class="bg-gradient-to-r {{ $gradient }} rounded-xl p-6 text-white mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold mb-2">
                @if($icon)
                    <i class="fas {{ $icon }} mr-3"></i>
                @endif
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="text-purple-100">{{ $subtitle }}</p>
            @endif
        </div>
        @if($action)
            <div>
                {{ $action }}
            </div>
        @endif
    </div>
</div>


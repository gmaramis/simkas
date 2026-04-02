@props([
    'title',
    'value',
    'icon' => 'fa-chart-line',
    'gradient' => 'from-blue-400 to-blue-500',
    'iconColor' => 'text-blue-100'
])

<div class="bg-gradient-to-r {{ $gradient }} rounded-2xl p-6 text-white shadow-lg">
    <div class="flex items-center justify-between">
        <div>
            <p class="{{ $iconColor }} text-sm font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold">{{ $value }}</p>
        </div>
        <div class="text-4xl opacity-80">
            <i class="fas {{ $icon }}"></i>
        </div>
    </div>
</div>


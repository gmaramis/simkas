@props(['status', 'size' => 'md'])

@php
    $styles = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'approved' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
        'realized' => 'bg-blue-100 text-blue-800',
        'active' => 'bg-green-100 text-green-800',
        'inactive' => 'bg-gray-100 text-gray-800',
    ];
    
    $icons = [
        'pending' => 'fa-clock',
        'approved' => 'fa-check-circle',
        'rejected' => 'fa-times-circle',
        'realized' => 'fa-check-double',
        'active' => 'fa-check',
        'inactive' => 'fa-times',
    ];
    
    $labels = [
        'pending' => 'Pending',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'realized' => 'Direalisasi',
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
    ];
    
    $sizeClasses = [
        'sm' => 'text-xs px-2 py-0.5',
        'md' => 'text-xs px-2.5 py-0.5',
        'lg' => 'text-sm px-3 py-1',
    ];
    
    $style = $styles[$status] ?? 'bg-gray-100 text-gray-800';
    $icon = $icons[$status] ?? 'fa-circle';
    $label = $labels[$status] ?? ucfirst($status);
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<span class="inline-flex items-center {{ $sizeClass }} rounded-full font-medium {{ $style }}">
    <i class="fas {{ $icon }} mr-1"></i>
    {{ $label }}
</span>


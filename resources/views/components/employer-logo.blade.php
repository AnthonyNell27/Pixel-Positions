@props(['employer', 'width' => 90])

@php
    $logoSrc = str_starts_with($employer->logo, 'http')
        ? $employer->logo
        : asset('storage/' . $employer->logo);
    $fallbackSrc = 'https://ui-avatars.com/api/?name=' . urlencode($employer->name) . '&size=' . $width . '&background=4f46e5&color=fff';
@endphp
<img src="{{ $logoSrc }}"
     alt="{{ $employer->name }}"
     class="rounded-xl shrink-0"
     style="width: {{ $width }}px; height: {{ $width }}px; min-width: {{ $width }}px; min-height: {{ $width }}px; object-fit: cover; object-position: center;"
     width="{{ $width }}"
     height="{{ $width }}"
     onerror="this.onerror=null; this.src='{{ $fallbackSrc }}';">

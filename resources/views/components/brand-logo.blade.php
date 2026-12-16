@props(['size' => 'md'])

@php
    $heightClass = match ($size) {
        'xl' => 'h-20 sm:h-24 w-auto',
        'lg' => 'h-14 sm:h-16 w-auto',
        'sm' => 'h-8 sm:h-9 w-auto',
        default => 'h-9 sm:h-12 w-auto',
    };

    $logoUrl = \App\Models\SiteSetting::getImageUrl('site_logo', asset('images/castlix-logo.png'));
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center select-none shrink-0']) }}>
    <img src="{{ $logoUrl }}"
         alt="CASTLIX — Your talent Our spotlight"
         class="{{ $heightClass }} object-contain">
</div>

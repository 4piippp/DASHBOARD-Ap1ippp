@props(['size' => 40])

@php
    $uid = 'ap1-' . uniqid();
@endphp

<svg
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 64 64"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="Dashboard by Ap1ippp logo"
    {{ $attributes }}
>
    <defs>
        <linearGradient id="{{ $uid }}-grad" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="var(--accent, #3b82f6)" />
            <stop offset="100%" stop-color="var(--accent-strong, #6366f1)" />
        </linearGradient>
        <linearGradient id="{{ $uid }}-glass" x1="16" y1="12" x2="48" y2="52" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#ffffff" stop-opacity="0.96" />
            <stop offset="100%" stop-color="#ffffff" stop-opacity="0.72" />
        </linearGradient>
    </defs>

    <!-- Modern Squircle Base -->
    <rect x="4" y="4" width="56" height="56" rx="18" fill="url(#{{ $uid }}-grad)" />
    <rect x="4.75" y="4.75" width="54.5" height="54.5" rx="17.25" stroke="#ffffff" stroke-opacity="0.28" stroke-width="1.5" />

    <!-- Architectural Roof / Geometric 'A' Monogram -->
    <path
        d="M19 46L32 17L45 46"
        stroke="url(#{{ $uid }}-glass)"
        stroke-width="4.5"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
    <path
        d="M24.5 36.5H39.5"
        stroke="#ffffff"
        stroke-width="4"
        stroke-linecap="round"
    />
    <!-- Modern Accent Node -->
    <circle cx="32" cy="17" r="3.2" fill="#ffffff" />
</svg>

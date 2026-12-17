<svg {{ $attributes->merge([
    'xmlns' => 'http://www.w3.org/2000/svg',
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '2',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'class' => 'inline-block select-none overflow-visible'
]) }}>
    <path class="lucide-bell-electric-ring" d="M18.8 4A11 11 0 0 1 20 9" />
    <circle cx="9" cy="9" r="7" />
    <path d="M9 9h.01" />
    <rect x="4" y="16" width="10" height="6" rx="2" />
    <g class="lucide-bell-electric-striker">
        <path d="M18.518 17.347A7 7 0 0 1 14 19" />
        <circle cx="20" cy="16" r="2" />
    </g>
    <style>
        .lucide-bell-electric-ring {
            transition: opacity 0.2s ease-in-out, transform 0.2s ease-in-out;
            opacity: 0.5;
            transform-origin: 9px 9px;
        }
        .lucide-bell-electric-striker {
            transform-origin: 14px 19px;
            transition: transform 0.15s ease-in-out;
        }
        @keyframes lucide-bell-electric-strike {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-8deg); }
            50% { transform: rotate(3deg); }
            75% { transform: rotate(-6deg); }
        }
        @keyframes lucide-bell-electric-wave {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }
        .group:hover .lucide-bell-electric-striker,
        .lucide-bell-electric-striker:hover {
            animation: lucide-bell-electric-strike 0.35s ease-in-out infinite;
        }
        .group:hover .lucide-bell-electric-ring,
        .lucide-bell-electric-ring:hover {
            animation: lucide-bell-electric-wave 0.35s ease-in-out infinite;
        }
    </style>
</svg>

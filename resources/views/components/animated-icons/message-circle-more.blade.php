<svg {{ $attributes->merge([
    'xmlns' => 'http://www.w3.org/2000/svg',
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '2',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'class' => 'lucide-animated-message-circle-more inline-block select-none overflow-visible'
]) }}>
    <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
    <path class="lucide-msg-dot lucide-msg-dot-1" d="M8 12h.01" />
    <path class="lucide-msg-dot lucide-msg-dot-2" d="M12 12h.01" />
    <path class="lucide-msg-dot lucide-msg-dot-3" d="M16 12h.01" />
    <style>
        .lucide-msg-dot-1 {
            transform-origin: 8px 12px;
            transition: opacity 0.2s ease-in-out;
        }
        .lucide-msg-dot-2 {
            transform-origin: 12px 12px;
            transition: opacity 0.2s ease-in-out;
        }
        .lucide-msg-dot-3 {
            transform-origin: 16px 12px;
            transition: opacity 0.2s ease-in-out;
        }
        @keyframes lucide-msg-dot-wave {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            30% {
                opacity: 0.2;
                transform: scale(0.6);
            }
            60% {
                opacity: 1;
                transform: scale(1.25);
            }
        }
        .group:hover .lucide-msg-dot-1,
        .lucide-animated-message-circle-more:hover .lucide-msg-dot-1 {
            animation: lucide-msg-dot-wave 1.2s ease-in-out infinite;
            animation-delay: 0s;
        }
        .group:hover .lucide-msg-dot-2,
        .lucide-animated-message-circle-more:hover .lucide-msg-dot-2 {
            animation: lucide-msg-dot-wave 1.2s ease-in-out infinite;
            animation-delay: 0.18s;
        }
        .group:hover .lucide-msg-dot-3,
        .lucide-animated-message-circle-more:hover .lucide-msg-dot-3 {
            animation: lucide-msg-dot-wave 1.2s ease-in-out infinite;
            animation-delay: 0.36s;
        }
    </style>
</svg>

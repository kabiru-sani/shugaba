@props(['size' => 48])
@php($uid = 'crest-'.substr(md5(uniqid('', true)), 0, 6))
<span class="sg-crest-emblem" style="width:{{ $size }}px;height:{{ $size }}px;" aria-hidden="true">
    <svg viewBox="0 0 80 84" width="{{ $size }}" height="{{ $size }}" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $uid }}-bg" x1="12" y1="6" x2="68" y2="78" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#0E0B8E"/>
                <stop offset="52%" stop-color="#030163"/>
                <stop offset="100%" stop-color="#010029"/>
            </linearGradient>
            <linearGradient id="{{ $uid }}-gold" x1="10" y1="6" x2="70" y2="78" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FAF0C8"/>
                <stop offset="45%" stop-color="#D4AF52"/>
                <stop offset="85%" stop-color="#A67E26"/>
                <stop offset="100%" stop-color="#F2DA96"/>
            </linearGradient>
        </defs>

        {{-- Sculpted Sovereign Shield Base --}}
        <path d="M40 4L71 14.5V41.5C71 59.5 58.2 73.2 40 80C21.8 73.2 9 59.5 9 41.5V14.5L40 4Z" fill="url(#{{ $uid }}-bg)" stroke="url(#{{ $uid }}-gold)" stroke-width="2.6" stroke-linejoin="round"/>

        {{-- Inner Hairline Filigree Shield --}}
        <path d="M40 9.5L65.5 18.2V41.2C65.5 56.2 55 67.6 40 73.6C25 67.6 14.5 56.2 14.5 41.2V18.2L40 9.5Z" stroke="url(#{{ $uid }}-gold)" stroke-opacity="0.48" stroke-width="1"/>

        {{-- Sovereign 5-Point Star Crown --}}
        <path d="M40 14.5L42.1 20.1L48 20.3L43.4 23.9L45 29.5L40 26.2L35 29.5L36.6 23.9L32 20.3L37.9 20.1L40 14.5Z" fill="url(#{{ $uid }}-gold)"/>

        {{-- Flanking Gold Accent Lines --}}
        <line x1="21" y1="24" x2="29" y2="24" stroke="url(#{{ $uid }}-gold)" stroke-opacity="0.55" stroke-width="1.2" stroke-linecap="round"/>
        <line x1="51" y1="24" x2="59" y2="24" stroke="url(#{{ $uid }}-gold)" stroke-opacity="0.55" stroke-width="1.2" stroke-linecap="round"/>

        {{-- Sculpted Metallic UMS Monogram --}}
        <text x="40" y="51.5" text-anchor="middle" fill="url(#{{ $uid }}-gold)" font-family="Cormorant Garamond, Georgia, serif" font-size="22.5" font-weight="700" letter-spacing="1.2">UMS</text>

        {{-- Subtle Peacekeeping Laurel Arcs --}}
        <path d="M24 58.5C28.5 64 33.8 66.8 40 67.8C46.2 66.8 51.5 64 56 58.5" stroke="url(#{{ $uid }}-gold)" stroke-width="1.6" stroke-linecap="round" stroke-opacity="0.85"/>
        <circle cx="40" cy="67.8" r="2.2" fill="url(#{{ $uid }}-gold)"/>
    </svg>
</span>

@props(['type' => 'hero'])

@if($type === 'hero')
<svg viewBox="0 0 560 380" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-xl">
    <!-- World map subtle backdrop -->
    <circle cx="340" cy="175" r="145" fill="url(#cherryGlow)" opacity="0.22"/>
    <ellipse cx="340" cy="175" rx="135" ry="135" stroke="#A30D2D" stroke-opacity="0.18" stroke-width="1.5" stroke-dasharray="4 6"/>
    <ellipse cx="340" cy="175" rx="95" ry="135" stroke="#A30D2D" stroke-opacity="0.14" stroke-width="1.2"/>
    <path d="M210 175H470M235 120H445M235 230H445" stroke="#A30D2D" stroke-opacity="0.14" stroke-width="1.2"/>

    <!-- Route arc -->
    <path d="M90 270 C190 120, 350 95, 480 125" stroke="#A30D2D" stroke-width="2.5" stroke-dasharray="6 6"/>
    <circle cx="90" cy="270" r="6" fill="#A30D2D"/>
    <circle cx="480" cy="125" r="6" fill="#700D24"/>

    <!-- Cargo Plane -->
    <g transform="translate(335,55) rotate(-14)">
        <path d="M10 38 L78 24 L115 8 L126 12 L94 34 L132 42 L144 33 L152 36 L138 50 L146 62 L138 64 L126 52 L88 48 L52 68 L38 65 L64 44 L14 46 Z" fill="#24212A"/>
        <path d="M25 39 L80 28 L112 14" stroke="#FCE8ED" stroke-width="2.5" stroke-linecap="round"/>
        <rect x="44" y="34" width="26" height="5" rx="2" fill="#A30D2D"/>
    </g>

    <!-- Ocean Waves -->
    <path d="M40 315 Q120 295 200 315 T360 315 T520 315 L520 355 L40 355 Z" fill="#FCE8ED"/>
    <path d="M40 328 Q130 310 220 328 T400 328 T520 328" stroke="#A30D2D" stroke-opacity="0.35" stroke-width="2" fill="none"/>

    <!-- Cargo Ship -->
    <g transform="translate(155,190)">
        <!-- Hull -->
        <path d="M18 85 L275 85 L255 122 L38 122 Z" fill="#24212A"/>
        <path d="M26 98 L266 98 L261 108 L31 108 Z" fill="#A30D2D"/>
        <!-- Bridge -->
        <rect x="208" y="42" width="38" height="43" rx="4" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
        <rect x="215" y="50" width="24" height="8" rx="2" fill="#24212A"/>
        <rect x="223" y="25" width="10" height="17" rx="2" fill="#700D24"/>
        <!-- Containers -->
        <rect x="45" y="61" width="36" height="24" rx="3" fill="#A30D2D"/>
        <rect x="85" y="61" width="36" height="24" rx="3" fill="#700D24"/>
        <rect x="125" y="61" width="36" height="24" rx="3" fill="#D94664"/>
        <rect x="165" y="61" width="36" height="24" rx="3" fill="#24212A"/>
        <rect x="65" y="37" width="36" height="24" rx="3" fill="#FCE8ED" stroke="#A30D2D" stroke-width="1.5"/>
        <rect x="105" y="37" width="36" height="24" rx="3" fill="#A30D2D"/>
        <rect x="145" y="37" width="36" height="24" rx="3" fill="#700D24"/>
    </g>

    <!-- Delivery Truck on Left Dock -->
    <g transform="translate(36,245)">
        <rect x="0" y="12" width="66" height="36" rx="5" fill="#A30D2D"/>
        <path d="M68 20 L92 20 L102 32 L102 48 L68 48 Z" fill="#24212A"/>
        <rect x="74" y="24" width="16" height="10" rx="2" fill="#FCE8ED"/>
        <circle cx="20" cy="50" r="8" fill="#24212A" stroke="#FFF9F5" stroke-width="2.5"/>
        <circle cx="84" cy="50" r="8" fill="#24212A" stroke="#FFF9F5" stroke-width="2.5"/>
    </g>

    <defs>
        <radialGradient id="cherryGlow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(340 175) rotate(90) scale(145)">
            <stop stop-color="#A30D2D"/>
            <stop offset="1" stop-color="#FCE8ED" stop-opacity="0"/>
        </radialGradient>
    </defs>
</svg>
@elseif($type === 'globe-ship')
<svg viewBox="0 0 320 260" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
    <circle cx="160" cy="115" r="88" fill="#FFFFFF" fill-opacity="0.12"/>
    <circle cx="160" cy="115" r="72" stroke="#FCE8ED" stroke-opacity="0.45" stroke-width="1.5" stroke-dasharray="4 4"/>
    <ellipse cx="160" cy="115" rx="38" ry="72" stroke="#FCE8ED" stroke-opacity="0.35" stroke-width="1.2"/>
    <path d="M88 115H232M102 82H218M102 148H218" stroke="#FCE8ED" stroke-opacity="0.35" stroke-width="1.2"/>
    <!-- Ship -->
    <g transform="translate(55,148)">
        <path d="M10 42 L200 42 L185 68 L25 68 Z" fill="#24212A"/>
        <rect x="148" y="16" width="28" height="26" rx="3" fill="#FFF9F5"/>
        <rect x="34" y="24" width="26" height="18" rx="2" fill="#FCE8ED"/>
        <rect x="64" y="24" width="26" height="18" rx="2" fill="#A30D2D" stroke="#FCE8ED" stroke-width="1"/>
        <rect x="94" y="24" width="26" height="18" rx="2" fill="#FCE8ED"/>
        <rect x="124" y="24" width="20" height="18" rx="2" fill="#700D24" stroke="#FCE8ED" stroke-width="1"/>
    </g>
    <path d="M25 225 Q95 212 165 225 T295 225" stroke="#FCE8ED" stroke-opacity="0.5" stroke-width="2" fill="none"/>
</svg>
@elseif($type === 'plane-containers')
<svg viewBox="0 0 320 260" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
    <!-- Plane -->
    <g transform="translate(110,25) rotate(-12)">
        <path d="M5 35 L68 22 L102 6 L112 10 L82 31 L118 39 L128 30 L136 33 L123 46 L130 57 L123 59 L112 48 L76 44 L44 62 L31 59 L55 40 L8 42 Z" fill="#FFF9F5"/>
        <rect x="38" y="31" width="22" height="4" rx="2" fill="#A30D2D"/>
    </g>
    <!-- Stacked Containers -->
    <g transform="translate(45,125)">
        <rect x="0" y="52" width="72" height="44" rx="4" fill="#24212A"/>
        <rect x="78" y="52" width="72" height="44" rx="4" fill="#FCE8ED"/>
        <rect x="156" y="52" width="72" height="44" rx="4" fill="#700D24" stroke="#FCE8ED" stroke-width="1.2"/>
        <rect x="38" y="6" width="72" height="44" rx="4" fill="#FFF9F5"/>
        <rect x="116" y="6" width="72" height="44" rx="4" fill="#24212A"/>
    </g>
</svg>
@endif

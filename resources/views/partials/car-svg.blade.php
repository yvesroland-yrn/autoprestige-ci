<svg viewBox="0 0 400 160" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="g{{ md5($color) }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fff" stop-opacity=".45"/>
            <stop offset=".35" stop-color="{{ $color }}"/>
            <stop offset="1" stop-color="#000" stop-opacity=".9"/>
        </linearGradient>
    </defs>
    <path d="M20 112 L22 84 Q24 74 40 72 L110 68 L150 36 Q160 28 180 28 L290 30 Q310 31 322 42 L350 68 Q378 72 384 88 L386 112 Z" fill="url(#g{{ md5($color) }})"/>
    <path d="M158 42 Q164 36 178 36 L236 37 L236 66 L124 68 Z M246 37 L288 38 Q302 39 312 48 L330 66 L246 66 Z" fill="#0b0f16" opacity=".85"/>
    <rect x="352" y="80" width="30" height="5" rx="2" fill="#dff3ff"/>
    <rect x="18" y="84" width="16" height="5" rx="2" fill="#ff2030"/>
    <circle cx="100" cy="114" r="28" fill="#111"/><circle cx="100" cy="114" r="17" fill="#c9ccd2"/>
    <circle cx="310" cy="114" r="28" fill="#111"/><circle cx="310" cy="114" r="17" fill="#c9ccd2"/>
</svg>

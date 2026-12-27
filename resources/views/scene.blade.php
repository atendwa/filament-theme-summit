<svg class="sk-panel" viewBox="0 0 600 640" preserveAspectRatio="xMidYMid slice" fill="none">
    <defs>
        <linearGradient id="su-sky" x2="0" y2="1">
            <stop stop-color="var(--sky-top)" />
            <stop offset="1" stop-color="var(--sky-foot)" />
        </linearGradient>
        <linearGradient id="su-code" x2="0" y2="1">
            <stop offset=".25" stop-color="#fff" />
            <stop offset="1" stop-color="#fff" stop-opacity=".45" />
        </linearGradient>
        <linearGradient id="su-front" x2="0" y2="1">
            <stop stop-color="var(--ridge-3)" />
            <stop offset="1" stop-color="var(--sky-top)" />
        </linearGradient>
    </defs>
    <path d="M0 0H600V640H0Z" fill="url(#su-sky)" />
    <g fill="#fff">
        <circle cx="82" cy="150" r="1.800" opacity=".7" />
        <circle cx="152" cy="236" r="1.500" opacity=".5" />
        <circle cx="214" cy="132" r="2.200" opacity=".8" />
        <circle cx="508" cy="146" r="1.800" opacity=".6" />
        <circle cx="556" cy="238" r="2.200" opacity=".7" />
        <circle cx="452" cy="224" r="1.500" opacity=".5" />
        <circle cx="306" cy="126" r="1.500" opacity=".5" />
    </g>

    @if ($code)
        <path d="M0 470 92 392 168 440 262 356 340 424 430 366 512 426 600 372V640H0Z" fill="var(--ridge-1)" />
        <text
            x="300"
            y="418"
            text-anchor="middle"
            font-size="262"
            font-weight="600"
            letter-spacing="-10"
            fill="url(#su-code)"
        >
            {{ $code }}
        </text>
        <path d="M0 452 74 408 150 446 236 378 300 420 388 366 470 428 540 396 600 430V640H0Z" fill="var(--ridge-2)" />
        <path d="M0 540 110 470 204 520 330 440 452 516 530 476 600 510V640H0Z" fill="url(#su-front)" />
        <path d="M300 236v-62" stroke="#fff" stroke-width="3" stroke-linecap="round" />
        <path d="M301.500 174l40 13-40 14Z" fill="var(--flag)" />
    @else
        <path d="M0 430 96 338 170 392 250 300 352 408 442 330 600 440V640H0Z" fill="var(--ridge-1)" />
        <path d="M0 520 88 452 150 486 248 372 296 410 384 238 446 330 486 306 600 438V640H0Z" fill="var(--ridge-2)" />
        <path d="M384 238 338 328l26-12 20 22 22-26 28 14 12 4Z" fill="#fff" opacity=".88" />
        <path d="M0 590 120 508 214 552 338 462 452 540 528 502 600 536V640H0Z" fill="url(#su-front)" />
        <path
            d="M58 580 148 520 226 470 262 424 304 416 340 340 384 238"
            stroke="var(--flag)"
            stroke-width="3"
            stroke-dasharray="1 10"
            stroke-linecap="round"
        />
        <g fill="var(--sky-foot)" stroke="var(--flag)" stroke-width="3">
            <circle cx="58" cy="580" r="6" />
            <circle cx="226" cy="470" r="6" />
            <circle cx="304" cy="416" r="6" />
        </g>
        <path d="M384 238v-58" stroke="#fff" stroke-width="3" stroke-linecap="round" />
        <path d="M385.500 180l40 13-40 14Z" fill="var(--flag)" />
    @endif
</svg>

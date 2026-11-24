@props(['scene' => 'musculacion'])

<svg
    {{ $attributes->merge([
        'viewBox' => '0 0 420 320',
        'aria-hidden' => 'true',
        'class' => 'block h-auto w-full',
    ]) }}
    xmlns="http://www.w3.org/2000/svg"
>
    @switch($scene)
        @case('musculacion')
            {{-- muro y piso --}}
            <rect width="420" height="320" fill="#efb51b" />
            <rect y="252" width="420" height="68" fill="#e7dcc2" />
            <path d="M0 252h420" stroke="#16130f" stroke-width="8" />

            {{-- ventana --}}
            <rect x="292" y="34" width="96" height="96" fill="#f7f1e1" stroke="#16130f" stroke-width="7" />
            <path d="M340 34v96M292 82h96" stroke="#16130f" stroke-width="6" />
            <path d="M292 130h96v0" stroke="#16130f" stroke-width="7" />

            {{-- reloj --}}
            <circle cx="246" cy="62" r="18" fill="#f7f1e1" stroke="#16130f" stroke-width="6" />
            <path d="M246 52v11l8 5" stroke="#16130f" stroke-width="4" stroke-linecap="round" />

            {{-- rack --}}
            <rect x="48" y="96" width="14" height="156" fill="#16130f" />
            <rect x="176" y="96" width="14" height="156" fill="#16130f" />
            <rect x="48" y="96" width="142" height="13" fill="#16130f" />
            <rect x="36" y="244" width="34" height="10" fill="#16130f" />
            <rect x="168" y="244" width="34" height="10" fill="#16130f" />
            <rect x="54" y="168" width="12" height="9" fill="#16130f" />
            <rect x="172" y="168" width="12" height="9" fill="#16130f" />

            {{-- barra cargada --}}
            <path d="M26 152h186" stroke="#16130f" stroke-width="9" stroke-linecap="round" />
            <rect x="26" y="124" width="18" height="56" fill="#1c3f6e" stroke="#16130f" stroke-width="5" />
            <rect x="50" y="132" width="11" height="40" fill="#c42b1c" stroke="#16130f" stroke-width="4" />
            <rect x="194" y="124" width="18" height="56" fill="#1c3f6e" stroke="#16130f" stroke-width="5" />
            <rect x="177" y="132" width="11" height="40" fill="#c42b1c" stroke="#16130f" stroke-width="4" />

            {{-- banco --}}
            <rect x="212" y="204" width="138" height="16" fill="#1c3f6e" stroke="#16130f" stroke-width="6" />
            <path d="M226 220v32M336 220v32" stroke="#16130f" stroke-width="8" stroke-linecap="round" />
            <path d="M214 252h24M324 252h24" stroke="#16130f" stroke-width="7" stroke-linecap="round" />

            {{-- mancuernas en el piso --}}
            <g stroke="#16130f" stroke-width="5">
                <rect x="364" y="222" width="11" height="22" fill="#f7f1e1" />
                <rect x="386" y="222" width="11" height="22" fill="#f7f1e1" />
                <path d="M375 233h11" />
                <rect x="360" y="244" width="9" height="18" fill="#c42b1c" />
                <rect x="378" y="244" width="9" height="18" fill="#c42b1c" />
                <path d="M369 253h9" />
            </g>

            {{-- sombras --}}
            <ellipse cx="118" cy="256" rx="86" ry="7" fill="#16130f" opacity="0.12" />
            <ellipse cx="280" cy="256" rx="74" ry="7" fill="#16130f" opacity="0.12" />
            @break

        @case('funcional')
            {{-- muro y piso --}}
            <rect width="420" height="320" fill="#f7f1e1" />
            <rect width="420" height="108" fill="#1c3f6e" />
            <path d="M0 108h420" stroke="#16130f" stroke-width="8" />
            <rect y="276" width="420" height="44" fill="#e7dcc2" />
            <path d="M0 276h420" stroke="#16130f" stroke-width="8" />

            {{-- gancho y soga --}}
            <path d="M334 30v16" stroke="#f7f1e1" stroke-width="7" stroke-linecap="round" />
            <path d="M334 46c-24 12-24 40 0 52s24 40 0 52" stroke="#f7f1e1" stroke-width="7" stroke-linecap="round" />

            {{-- colchonetas apoyadas --}}
            <rect x="30" y="150" width="30" height="126" fill="#e7dcc2" stroke="#16130f" stroke-width="6" />
            <rect x="64" y="164" width="26" height="112" fill="#efb51b" stroke="#16130f" stroke-width="6" />
            <path d="M30 162h30M64 176h26" stroke="#16130f" stroke-width="5" />

            {{-- kettlebell grande --}}
            <path d="M96 196c-15 0-26-12-26-27s11-28 26-28h34c15 0 26 13 26 28s-11 27-26 27" fill="none" stroke="#16130f" stroke-width="13" stroke-linecap="round" />
            <circle cx="113" cy="238" r="50" fill="#16130f" />
            <path d="M84 214a36 36 0 0 1 26-14" stroke="#efb51b" stroke-width="9" stroke-linecap="round" />

            {{-- kettlebell rojo --}}
            <path d="M196 240c-9 0-16-7-16-16s7-17 16-17h24c9 0 16 8 16 17s-7 16-16 16" fill="none" stroke="#16130f" stroke-width="9" stroke-linecap="round" />
            <circle cx="208" cy="268" r="30" fill="#c42b1c" stroke="#16130f" stroke-width="6" />

            {{-- balón medicinal --}}
            <circle cx="322" cy="240" r="36" fill="#efb51b" stroke="#16130f" stroke-width="7" />
            <path d="M290 230c18 12 46 12 64 0M322 204v72M306 208c-10 20-10 44 0 64M338 208c10 20 10 44 0 64" stroke="#16130f" stroke-width="4" />

            {{-- sombras --}}
            <ellipse cx="113" cy="286" rx="58" ry="7" fill="#16130f" opacity="0.12" />
            <ellipse cx="322" cy="278" rx="42" ry="6" fill="#16130f" opacity="0.12" />
            @break

        @case('entrada')
            {{-- muro --}}
            <rect width="420" height="320" fill="#f7f1e1" />

            {{-- toldo --}}
            <rect width="420" height="30" fill="#efb51b" />
            <g stroke="#c42b1c" stroke-width="24">
                <path d="M30 0v30M90 0v30M150 0v30M210 0v30M270 0v30M330 0v30M390 0v30" />
            </g>
            <path d="M0 30q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0q15 16 30 0" fill="#f7f1e1" stroke="#16130f" stroke-width="6" />

            {{-- reja enrollada --}}
            <rect x="40" y="52" width="140" height="26" fill="#e7dcc2" stroke="#16130f" stroke-width="6" />
            <g stroke="#16130f" stroke-width="4">
                <path d="M52 52v26M64 52v26M76 52v26M88 52v26M100 52v26M112 52v26M124 52v26M136 52v26M148 52v26M160 52v26" />
            </g>

            {{-- interior abierto --}}
            <rect x="40" y="78" width="140" height="182" fill="#16130f" />
            <rect x="40" y="78" width="140" height="182" fill="none" stroke="#16130f" stroke-width="8" />
            <circle cx="110" cy="112" r="10" fill="#efb51b" />
            <path d="M110 122v14" stroke="#efb51b" stroke-width="4" />
            <rect x="62" y="196" width="96" height="12" fill="#1c3f6e" />
            <path d="M70 208v30M150 208v30" stroke="#1c3f6e" stroke-width="7" />
            <path d="M56 238h108" stroke="#f7f1e1" stroke-width="5" opacity="0.35" />

            {{-- puerta cerrada --}}
            <rect x="212" y="84" width="96" height="176" fill="#1c3f6e" stroke="#16130f" stroke-width="7" />
            <rect x="228" y="100" width="64" height="58" fill="#f7f1e1" stroke="#16130f" stroke-width="5" />
            <path d="M228 129h64" stroke="#16130f" stroke-width="4" />
            <circle cx="292" cy="186" r="6" fill="#efb51b" />

            {{-- placa colgante --}}
            <rect x="330" y="92" width="66" height="80" fill="#c42b1c" stroke="#16130f" stroke-width="6" />
            <path d="M344 112h38M344 128h38M344 144h22" stroke="#f7f1e1" stroke-width="6" />
            <path d="M363 92V74" stroke="#16130f" stroke-width="5" />

            {{-- gradas y piso --}}
            <path d="M0 260h420" stroke="#16130f" stroke-width="8" />
            <rect x="30" y="260" width="166" height="18" fill="#efb51b" stroke="#16130f" stroke-width="6" />
            <rect x="14" y="278" width="198" height="18" fill="#efb51b" stroke="#16130f" stroke-width="6" />
            <path d="M212 300h208" stroke="#16130f" stroke-width="6" />
            @break
    @endswitch
</svg>

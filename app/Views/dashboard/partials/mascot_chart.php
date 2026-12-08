<?php
/** @var string $mascotId */
/** @var string $mascotAria */
/** @var string $mascotBubble */
$suffix = esc($mascotId ?? 'default');
$aria   = esc($mascotAria ?? 'Sentuh karakter maskot GiziMahasiswa');
$bubble = esc($mascotBubble ?? 'Halo! Sentuh aku ya');
?>

<!--PARTIAL MASKOT DI TENGAH DIAGRAM (mascot_chart.php) -->

<div class="gm-mascot-box is-in-chart"
     id="gmMascotBox_<?= $suffix ?>"
     data-mascot-instance="true">
    <div class="gm-mascot-bubble" id="gmMascotBubble_<?= $suffix ?>"><?= $bubble ?></div>

    <button type="button"
            class="gm-mascot-btn"
            id="gmMascotBtn_<?= $suffix ?>"
            aria-label="<?= $aria ?>">
        <svg class="gm-mascot-svg" id="gmMascotSvg_<?= $suffix ?>" viewBox="0 0 120 120">
            <!-- //////////////////////////////////////////////// -->
            <path d="M60 22 C52 10, 36 12, 36 24 C46 25, 54 24, 60 22 Z" fill="#22c55e" />
            <path d="M60 22 C68 10, 84 12, 84 24 C74 25, 66 24, 60 22 Z" fill="#4ade80" />
            <line x1="60" y1="22" x2="60" y2="30" stroke="#16a34a" stroke-width="3" stroke-linecap="round" />

            <!-- ////////////////////////////////////////////////////////-->
            <circle cx="60" cy="64" r="34" fill="#3b82f6" />
            <circle cx="60" cy="64" r="34" fill="none" stroke="#93c5fd" stroke-width="2.5" opacity="0.55" />

            <!-- Pipi Merona -->
            <ellipse cx="38" cy="70" rx="5.5" ry="3.5" fill="#fb7185" opacity="0.75" />
            <ellipse cx="82" cy="70" rx="5.5" ry="3.5" fill="#fb7185" opacity="0.75" />

            <!-- Mata Normal -->
            <g class="gm-eye-normal">
                <circle cx="47" cy="60" r="4.5" fill="#ffffff" />
                <circle cx="48" cy="60" r="2.2" fill="#0f172a" />
                <circle cx="73" cy="60" r="4.5" fill="#ffffff" />
                <circle cx="74" cy="60" r="2.2" fill="#0f172a" />
            </g>

            <!-- Mata Gembira (^^) -->
            <g class="gm-eye-happy">
                <path d="M42 61 Q47 54 52 61" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" />
                <path d="M68 61 Q73 54 78 61" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" />
            </g>

            <!-- Mata Kaget (O O) -->
            <g class="gm-eye-shock">
                <circle cx="47" cy="60" r="6" fill="#ffffff" />
                <circle cx="47" cy="60" r="2.3" fill="#0f172a" />
                <circle cx="73" cy="60" r="6" fill="#ffffff" />
                <circle cx="73" cy="60" r="2.3" fill="#0f172a" />
            </g>

            <!-- Mulut Normal -->
            <path class="gm-mouth-normal"
                  d="M52 72 Q60 78 68 72"
                  fill="none"
                  stroke="#ffffff"
                  stroke-width="2.8"
                  stroke-linecap="round" />

            <!-- Mulut Senyum Lebar -->
            <path class="gm-mouth-happy"
                  d="M50 71 Q60 83 70 71 Z"
                  fill="#ffffff" />

            <!-- Mulut Kaget -->
            <ellipse class="gm-mouth-shock"
                     cx="60"
                     cy="74"
                     rx="5"
                     ry="6.5"
                     fill="#ffffff" />
        </svg>
    </button>
    <div class="gm-mascot-shadow"></div>
</div>
<!-- =========================================================
AKHIR PARTIAL MASKOT DI TENGAH DIAGRAM  -->
@php
    $gradId = 'zbChocoGrad_' . ($variant ?? 'a');
    $glossId = 'zbChocoGloss_' . ($variant ?? 'a');
@endphp
<div class="zb-drip-wrap" aria-hidden="true">
    <svg class="zb-drip-svg" viewBox="0 0 1200 180" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $gradId }}" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#4A210B"/>
                <stop offset="52%" stop-color="#6E340F"/>
                <stop offset="86%" stop-color="#8C481C"/>
                <stop offset="100%" stop-color="#53240A"/>
            </linearGradient>
            <linearGradient id="{{ $glossId }}" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.46"/>
                <stop offset="100%" stop-color="#FFF5D2" stop-opacity="0"/>
            </linearGradient>
        </defs>
        <!-- Rich melted cocoa wave -->
        <path
            d="M0,0 L1200,0 L1200,72
               C1186,108 1172,134 1152,132
               C1130,130 1126,80 1094,76
               C1062,72 1054,104 1028,104
               C1002,104 994,68 958,64
               C922,60 912,118 878,120
               C844,122 838,70 796,74
               C754,78 750,144 714,146
               C678,148 672,92 630,90
               C588,88 574,162 532,164
               C490,166 482,108 438,104
               C394,100 388,136 356,136
               C324,136 318,74 276,72
               C234,70 226,112 196,112
               C166,112 162,62 126,64
               C90,66 80,126 48,124
               C20,122 14,82 0,74 Z"
            fill="url(#{{ $gradId }})"
        />
        <!-- Soft glossy specular ribbons along drip curves -->
        <path
            d="M46,110 C60,110 68,78 96,60 M194,98 C208,98 214,72 240,56 M354,122 C370,122 378,94 406,82 M530,148 C550,148 564,106 592,82 M712,130 C730,130 740,94 766,70 M876,106 C894,106 904,76 928,58 M1150,118 C1164,118 1172,92 1184,66"
            fill="none"
            stroke="url(#{{ $glossId }})"
            stroke-width="7"
            stroke-linecap="round"
        />
        <ellipse cx="530" cy="142" rx="10" ry="4.5" fill="#FFFFFF" fill-opacity="0.34"/>
        <ellipse cx="714" cy="126" rx="9" ry="4" fill="#FFFFFF" fill-opacity="0.30"/>
        <ellipse cx="878" cy="103" rx="8" ry="3.5" fill="#FFFFFF" fill-opacity="0.28"/>
        <ellipse cx="48" cy="108" rx="7" ry="3.2" fill="#FFFFFF" fill-opacity="0.28"/>
    </svg>
</div>

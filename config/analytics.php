<?php

$adsId = env('GOOGLE_ADS_ID', env('GOOGLE_ADS_GTAG_ID'));

return [
    'yandex_metrika' => env('YANDEX_METRIKA_ID'),
    'clarity_project_id' => env('CLARITY_PROJECT_ID', '1016jha4qjw'),
    'google_ads' => $adsId,
    // У действующего тега Google Ads уже подключён поток GA4 сайта.
    'google_analytics' => env('GOOGLE_ANALYTICS_ID', $adsId === 'AW-18153321206' ? 'G-F2SX6SG3C0' : null),
    'exclude_ips' => array_filter(explode(',', env('YANDEX_METRIKA_EXCLUDE_IPS', ''))),
    'opt_out_cookie' => env('ANALYTICS_OPT_OUT_COOKIE', 'disable_analytics'),
];

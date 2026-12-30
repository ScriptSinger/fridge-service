@php($adsId = config('analytics.google_ads'))
@php($measurementId = config('analytics.google_analytics'))
@php($tagId = $adsId ?: $measurementId)
@php($optOutCookie = config('analytics.opt_out_cookie'))
@if(app()->environment('production') && $tagId && !request()->cookies->has($optOutCookie))
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $tagId }}" data-ga4-id="{{ $measurementId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @js($tagId));
        @if($adsId && $measurementId)
            gtag('config', @js($measurementId), { send_page_view: false });
        @endif
    </script>
@endif

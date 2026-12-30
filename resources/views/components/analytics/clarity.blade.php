@php($projectId = config('analytics.clarity_project_id'))
@if (is_string($projectId) && preg_match('/\A[a-zA-Z0-9]+\z/', $projectId)
    && !request()->cookies->has(config('analytics.opt_out_cookie'))
    && !in_array(request()->ip(), config('analytics.exclude_ips'), true))
    <script>
        (function (c, l, a, r, i, t, y) {
            c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); };
            t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i;
            y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
        })(window, document, 'clarity', 'script', @js($projectId));
    </script>
@endif

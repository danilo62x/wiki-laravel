{{-- Shared <head> contents + window.WK bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Compêndio — Wiki & Base de conhecimento</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors wiki/react src/data + stores).
    window.WK = {
        spaces: @json(\App\Support\WkData::spaces()),
        pages: @json(\App\Support\WkData::pages()),
        revisions: @json(\App\Support\WkData::revisions()),
        comments: @json(\App\Support\WkData::comments()),
        members: @json(\App\Support\WkData::members()),
        viewsSeries: @json(\App\Support\WkData::viewsSeries()),
        editsSeries: @json(\App\Support\WkData::editsSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')

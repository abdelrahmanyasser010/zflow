<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  @foreach ([16, 32, 48] as $size)
    <link rel="icon" type="image/png" sizes="{{ $size }}x{{ $size }}" href="/images/brand/favicon-{{ $size }}.png">
  @endforeach
  <link rel="apple-touch-icon" sizes="180x180" href="/images/brand/apple-touch-icon.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Theme bootstrap: runs before first paint so the correct theme never flashes.
       Prefers the stored choice, falls back to the OS color scheme on first visit. --}}
  <script>(function(){try{var s=localStorage.getItem('theme'),d=s?s==='dark':window.matchMedia('(prefers-color-scheme: dark)').matches,c=document.documentElement.classList;d?c.add('dark'):c.remove('dark');}catch(e){}})();</script>
  @php
    $seo = $page['props']['seo'] ?? null;
    $path = '/' . request()->path() . ($seo['suffix'] ?? '');
    $rest = substr($path, 3);
    $canonical = url($path);
  @endphp
  <link data-inertia="en" rel="alternate" hreflang="en" href="{{ url('/en' . $rest) }}">
  <link data-inertia="ar" rel="alternate" hreflang="ar" href="{{ url('/ar' . $rest) }}">
  <link data-inertia="default" rel="alternate" hreflang="x-default" href="{{ url('/en' . $rest) }}">
  <link data-inertia="canonical" rel="canonical" href="{{ $canonical }}">
  @if ($seo)
    <title data-inertia="">{{ $seo['title'] }}</title>
    <meta data-inertia="description" name="description" content="{{ $seo['description'] }}">
    <meta data-inertia="robots" name="robots" content="{{ $seo['robots'] }}">
    <meta data-inertia="og:title" property="og:title" content="{{ $seo['title'] }}">
    <meta data-inertia="og:description" property="og:description" content="{{ $seo['description'] }}">
    <meta data-inertia="og:url" property="og:url" content="{{ $canonical }}">
    @isset($seo['schema'])
      <script data-inertia="project" type="application/ld+json">@json($seo['schema'])</script>
    @endisset
  @endif
  <meta property="og:site_name" content="ZFlow Solutions">
  <meta property="og:type" content="website">
  <meta data-inertia="locale" property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_AR' : 'en_US' }}">
  <meta name="twitter:card" content="summary">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @inertiaHead
</head>
<body class="bg-surface text-body antialiased">
  @if ($seo && $seo['robots'] === 'index,follow')
    <noscript>
      @include('public-summary')
    </noscript>
  @endif
  @inertia
</body>
</html>

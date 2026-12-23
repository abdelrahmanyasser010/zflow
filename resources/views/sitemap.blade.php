<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@php $portfolioPaths = array_map(fn ($slug) => '/portfolio/'.$slug, array_keys(config('portfolio.projects'))); @endphp
@php $servicePaths = array_map(fn ($slug) => '/services/'.$slug, array_keys(config('expertise'))); @endphp
@foreach (['', '/portfolio', ...$portfolioPaths, '/about', '/services', ...$servicePaths, '/solutions', '/zoho', '/resources', '/contact', '/privacy'] as $path)
  @foreach (['en', 'ar'] as $locale)
  <url>
    <loc>{{ url('/' . $locale . $path) }}</loc>
    <xhtml:link rel="alternate" hreflang="en" href="{{ url('/en' . $path) }}"/>
    <xhtml:link rel="alternate" hreflang="ar" href="{{ url('/ar' . $path) }}"/>
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ url('/en' . $path) }}"/>
  </url>
  @endforeach
@endforeach

@foreach (config('products.detail_pages') as $slug)
  @foreach (['en', 'ar'] as $locale)
  <url>
    <loc>{{ url('/' . $locale . '/zoho/' . $slug) }}</loc>
    <xhtml:link rel="alternate" hreflang="en" href="{{ url('/en/zoho/' . $slug) }}"/>
    <xhtml:link rel="alternate" hreflang="ar" href="{{ url('/ar/zoho/' . $slug) }}"/>
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ url('/en/zoho/' . $slug) }}"/>
  </url>
  @endforeach
@endforeach
</urlset>

{{-- A usable, localized text summary for visitors who disable JavaScript.
     Use the same public copy as the interactive pages; never show bot-only copy. --}}
@php
    $locale = app()->getLocale();
    $component = $page['component'] ?? '';
    $props = $page['props'] ?? [];
    $products = ['crm' => 'Zoho CRM', 'books' => 'Zoho Books', 'creator' => 'Zoho Creator'];
@endphp
<main class="mx-auto max-w-4xl px-6 py-10">
    <nav aria-label="{{ __('site.nav.home') }}" class="mb-8 flex flex-wrap gap-4">
        <a class="underline" href="{{ url('/'.$locale) }}">{{ __('site.nav.home') }}</a>
        <a class="underline" href="{{ url('/'.$locale.'/about') }}">{{ __('site.nav.about') }}</a>
        <a class="underline" href="{{ url('/'.$locale.'/services') }}">{{ __('site.nav.services') }}</a>
        <a class="underline" href="{{ url('/'.$locale.'/zoho') }}">Zoho</a>
        <a class="underline" href="{{ url('/'.$locale.'/portfolio') }}">{{ __('site.nav.portfolio') }}</a>
        <a class="underline" href="{{ url('/'.$locale.'/contact') }}">{{ __('site.nav.contact') }}</a>
    </nav>

    <h1 class="mb-4 text-3xl font-bold">{{ $seo['title'] }}</h1>
    <p class="mb-6">{{ $seo['description'] }}</p>

    @if (in_array($component, ['Home', 'Zoho'], true))
        <p class="mb-6">{{ __($component === 'Home' ? 'site.hero.subtitle' : 'site.catalog.hero_sub') }}</p>
        <h2 class="mb-3 text-xl font-bold">{{ __('site.nav.services') }}</h2>
        <ul class="mb-6 list-inside list-disc space-y-2">
            @foreach (config('expertise') as $slug => $service)
                <li><a class="underline" href="{{ url('/'.$locale.'/services/'.$slug) }}">{{ __('expertise.'.$service['family'].'.title') }}</a></li>
            @endforeach
        </ul>
        <h2 class="mb-3 text-xl font-bold">Zoho</h2>
        <ul class="list-inside list-disc space-y-2">
            @foreach (config('products.detail_pages') as $slug)
                <li><a class="underline" href="{{ url('/'.$locale.'/zoho/'.$slug) }}">{{ $products[$slug] ?? __('site.products.pages.'.$slug.'.meta.title') }}</a></li>
            @endforeach
        </ul>
    @elseif ($component === 'Service')
        @foreach ($props['content']['items'] as [$heading, $description])
            <section class="mb-5">
                <h2 class="text-xl font-semibold">{{ $heading }}</h2>
                <p>{{ $description }}</p>
            </section>
        @endforeach
        <h2 class="text-xl font-semibold">{{ __('site.families.use') }}</h2>
        <p>{{ $props['content']['example'] }}</p>
    @elseif ($component === 'Product')
        @php $chapter = __('site.products.pages.'.$props['slug']); @endphp
        <h2 class="mb-3 text-xl font-bold">{{ $chapter['hero']['headline'] }}</h2>
        <p class="mb-6">{{ $chapter['hero']['sub'] }}</p>
        <h2 class="mb-3 text-xl font-bold">{{ __('site.products.ui.faq_title') }}</h2>
        @foreach ($chapter['faq'] as $faq)
            <section class="mb-5">
                <h3 class="font-semibold">{{ $faq['q'] }}</h3>
                <p>{{ $faq['a'] }}</p>
            </section>
        @endforeach
    @endif
</main>

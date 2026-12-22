@extends('layouts.public')

@php
    $name = $page['name'];
    $h1 = "Reparații parbrize în {$cityName}";
    $path = '/reparatie-parbriz-'.$slug;
    $leadUrl = route('lead.create', array_filter([
        'zona' => $slug === 'bucuresti' ? 'bucuresti' : 'alt_oras',
        'oras' => $slug === 'bucuresti' ? null : $cityName,
        'serviciu' => 'reparatie-parbriz',
    ]));
    $faq = array_merge($page['faq'], [
        ['Cum trimit fotografia?', 'Completezi cererea cu datele mașinii și descrii urma. După ce te contactăm, poți trimite fotografiile pe WhatsApp: una de aproape, cu o monedă lângă urmă, și una cu tot parbrizul.'],
    ]);
@endphp
@section('title', "Reparații parbrize {$name}: fisuri, ciobituri | inlocuireparbriz.ro")
@section('description', $page['meta'])
@section('og_image', $page['image'])

@section('content')
<section class="ip-hero">
    <div class="container">
        <nav class="ip-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Acasă</a>
            <span aria-hidden="true">›</span>
            <a href="{{ url('/reparatie-parbriz') }}">Reparație parbriz</a>
            <span aria-hidden="true">›</span>
            <span aria-current="page">{{ $cityName }}</span>
        </nav>
        <div class="ip-hero__grid">
            <div>
                <p class="ip-kicker">@include('partials.icon', ['name' => 'chip', 'size' => 16]) Ciobituri și fisuri mici</p>
                <h1 class="ip-hero__title">{{ $h1 }}</h1>
                <p class="ip-hero__lead">{{ $page['intro'] }}</p>
                <div class="ip-hero__actions">
                    <a href="{{ $leadUrl }}" class="ip-btn ip-btn--cta ip-btn--lg" data-track="cta_repair_city">Cere o evaluare</a>
                    <a href="#se-repara" class="ip-btn ip-btn--ghost ip-btn--lg">Se poate repara?</a>
                </div>
                <p class="ip-coverage-note {{ $active ? 'is-active' : '' }}">
                    @include('partials.icon', ['name' => $active ? 'check' : 'info', 'size' => 18])
                    @if ($active)
                        Ateliere partenere active în {{ $cityName }}: primești recomandarea și oferta în zona ta.
                    @else
                        Disponibilitate confirmată la cerere: îți spunem dacă un atelier partener din {{ $cityName }} preia lucrarea, înainte de orice angajament.
                    @endif
                </p>
            </div>
            @include('partials.photo', [
                'slug' => $page['image'], 'eager' => true, 'class' => 'ip-photo--hero',
                'alt' => \App\Support\Img::get($page['image'])['alt'].' – reparații parbrize '.$cityName,
            ])
        </div>
    </div>
</section>

<section class="ee-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="ee-prose ip-prose">
                    @foreach ($page['sections'] as $i => [$heading, $body])
                        <h2>{{ $heading }}</h2>
                        <p>{{ $body }}</p>
                        @if ($i === 0)
                            @include('partials.photo', ['slug' => $page['image2'], 'class' => 'ip-photo--inline', 'sizes' => '(min-width: 992px) 760px, 100vw', 'caption' => \App\Support\Img::get($page['image2'])['alt']])
                        @endif
                    @endforeach
                </div>
                <div class="mt-5" id="se-repara">
                    <h2 class="h3 mb-3">Se repară sau se schimbă?</h2>
                    @include('partials.compare-blocks', [
                        'leftTitle' => 'De obicei se repară',
                        'rightTitle' => 'De obicei se înlocuiește',
                        'leftItems' => ['Urmă mai mică decât o monedă', 'Recentă, fără apă și murdărie', 'Departe de marginea sticlei', 'În afara câmpului de vedere al șoferului'],
                        'rightItems' => ['Fisură lungă sau care crește', 'Pornită din marginea parbrizului', 'În fața șoferului sau a camerei', 'Mai multe impacturi apropiate'],
                    ])
                </div>
            </div>
            <div class="col-lg-4">
                <aside class="ee-panel ee-panel--sticky">
                    <h2 class="ee-panel__title">Evaluare în {{ $cityName }}</h2>
                    <p class="ee-panel__text">Spune-ne unde e urma, cât de mare e și ce mașină ai. Răspundem cu varianta recomandată: reparație sau înlocuire.</p>
                    <a href="{{ $leadUrl }}" class="ip-btn ip-btn--cta w-100" data-track="cta_repair_city_aside">Cere o evaluare</a>
                    <ul class="ip-checklist mt-3">
                        <li>@include('partials.icon', ['name' => 'check', 'size' => 16]) Ofertă înainte de programare</li>
                        <li>@include('partials.icon', ['name' => 'check', 'size' => 16]) Fără obligația de a accepta</li>
                    </ul>
                    <p class="ee-help mt-3 mb-0">Ai nevoie de sticlă nouă? Vezi <a href="{{ url('/inlocuire-parbriz-'.$slug) }}">înlocuire parbriz {{ $cityName }}</a>.</p>
                </aside>
            </div>
        </div>
    </div>
</section>

<section class="ee-section" id="intrebari">
    <div class="container ee-narrow">
        <div class="ee-section__head"><h2>Întrebări despre reparații în {{ $cityName }}</h2></div>
        <div class="ee-faq">
            @foreach ($faq as [$q, $a])
                <details class="ee-faq__item">
                    <summary>{{ $q }}</summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<section class="ee-section ee-section--alt">
    <div class="container">
        <h2 class="ip-section-title">Reparații parbrize în alte orașe</h2>
        @include('partials.repair-cities', ['items' => $others])
    </div>
</section>

@include('partials.cta-banner', [
    'ctaTitle' => "Ciobitură în parbriz, în {$cityName}?",
    'ctaText' => 'Trimite datele mașinii acum: cu cât urma e mai proaspătă, cu atât șansele de reparație sunt mai bune.',
    'ctaHref' => $leadUrl,
    'ctaLabel' => 'Cere o evaluare',
])

@push('head')
@php
    $canonical = \App\Support\Seo::canonical($path);
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Acasă', 'item' => \App\Support\Seo::canonical('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Reparație parbriz', 'item' => \App\Support\Seo::canonical('/reparatie-parbriz')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $h1, 'item' => $canonical],
        ]],
        ['@type' => 'Service', 'name' => $h1, 'serviceType' => 'Reparație parbriz', 'description' => $page['meta'],
            'provider' => ['@id' => url('/').'#organization'], 'areaServed' => ['@type' => 'City', 'name' => $cityName],
            'image' => \App\Support\Img::get($page['image'])['src'], 'url' => $canonical],
        ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq)],
    ]];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@endsection

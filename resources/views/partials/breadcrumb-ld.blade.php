{{-- BreadcrumbList (Schema.org). $items = [[nume, url|null], ...]; ultimul element fără url = pagina curentă. --}}
@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect($items)->values()->map(fn ($c, $i) => [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $c[0],
        'item' => $c[1] ?: \App\Support\Seo::canonical(),
    ])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

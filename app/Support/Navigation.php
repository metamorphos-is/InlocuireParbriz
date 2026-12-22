<?php

namespace App\Support;

use App\Models\City;
use Illuminate\Support\Facades\Cache;
use Throwable;

/** Construiește meniul „Locații”: regiunile fixe din config + orașele publicate din admin, grupate pe regiuni. */
final class Navigation
{
    public const MENU_CITIES = 10;

    /** @return array<int,array<string,mixed>> */
    public static function locationRegions(): array
    {
        $fixed = config('navigation.locatii.regions');
        $byKey = collect($fixed)->keyBy('key');

        try {
            $cities = Cache::remember('nav:cities:v2', 600, fn () => City::query()->withPublicPage()
                ->orderBy('sort_order')->orderBy('name')
                ->get(['name', 'slug', 'region', 'county'])
                ->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'region' => $c->region, 'county' => $c->county])
                ->all());
        } catch (Throwable) {
            $cities = [];
        }

        $item = fn ($c) => [
            'label' => $c['name'],
            'hint' => $c['county'] ? 'județul '.$c['county'] : 'înlocuire și montaj',
            'url' => '/inlocuire-parbriz-'.$c['slug'],
            'title' => 'Parbrize '.$c['name'],
        ];
        $ilfov = $byKey['ilfov'];
        $ilfov['items'] = array_map($item, array_values(array_filter($cities, fn ($c) => $c['region'] === 'bucuresti-ilfov')));
        $regions = [$byKey['bucuresti'], $ilfov];
        $icons = ['transilvania' => 'map', 'banat-crisana' => 'map', 'moldova' => 'map', 'muntenia' => 'map', 'oltenia' => 'map', 'dobrogea' => 'map'];

        foreach (City::REGIONS as $key => $label) {
            $items = array_values(array_filter($cities, fn ($c) => $c['region'] === $key));
            if ($key === 'bucuresti-ilfov' || ! $items) {
                continue;
            }
            $regions[] = [
                'key' => $key,
                'label' => $label,
                'icon' => $icons[$key] ?? 'map',
                'title' => "Înlocuire parbriz în {$label}",
                'description' => 'Trimite cererea din orașul tău — îți confirmăm disponibilitatea unui atelier partener din zonă.',
                'main' => ['label' => 'Cere ofertă din '.$label, 'url' => '/cerere-oferta?zona=alt_oras'],
                // În meniu doar orașele cu cele mai multe căutări; lista completă e pe prima pagină (#orase).
                'items' => array_map($item, array_slice($items, 0, self::MENU_CITIES)),
                'total' => count($items),
            ];
        }

        $regions[] = $byKey['alte'];

        return $regions;
    }

    public static function forget(): void
    {
        Cache::forget('nav:cities:v2');
        Cache::forget('home:cities:v1');
    }
}

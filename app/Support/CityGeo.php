<?php

namespace App\Support;

use App\Models\City;
use Illuminate\Support\Collection;

/** „Orașe apropiate”: cele mai apropiate pagini publicate, după coordonatele din config/city-geo.php. */
final class CityGeo
{
    /** @return Collection<int,City> */
    public static function nearest(City $city, int $limit = 6): Collection
    {
        $geo = config('city-geo', []);
        $cities = City::query()->withPublicPage()->where('id', '!=', $city->id)
            ->orderBy('sort_order')->get(['id', 'name', 'slug', 'region', 'county', 'sort_order']);

        if (! isset($geo[$city->slug])) {
            return $cities->where('region', $city->region)->take($limit)->values();
        }

        return $cities->filter(fn ($c) => isset($geo[$c->slug]))
            ->sortBy(fn ($c) => self::km($geo[$city->slug], $geo[$c->slug]))
            ->take($limit)->values();
    }

    /** @param array{0:float,1:float} $a @param array{0:float,1:float} $b */
    public static function km(array $a, array $b): float
    {
        $x = deg2rad($b[1] - $a[1]) * cos(deg2rad(($a[0] + $b[0]) / 2));

        return 6371 * hypot($x, deg2rad($b[0] - $a[0]));
    }
}

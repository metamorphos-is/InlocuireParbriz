<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Support\CityGeo;
use Illuminate\View\View;

class CityPageController extends Controller
{
    public function show(string $city): View
    {
        $model = City::query()->withPublicPage()->where('slug', $city)->firstOrFail();

        return view('pages.city', ['city' => $model, 'nearby' => CityGeo::nearest($model)]);
    }

    /** „Reparații parbrize + oraș” — conținutul stă în config/repair-cities.php. */
    public function repair(string $city): View
    {
        $page = config("repair-cities.{$city}");
        abort_unless($page, 404);
        $model = City::query()->where('slug', $city)->first();

        return view('pages.city-repair', [
            'slug' => $city,
            'page' => $page,
            'cityName' => $model?->name ?? $page['name'],
            'active' => $model?->hasActiveCoverage() ?? false,
            'others' => collect(config('repair-cities'))->except($city),
        ]);
    }
}

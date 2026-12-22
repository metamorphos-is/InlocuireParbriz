<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\PublishQueueItem;
use App\Support\CityGeo;
use App\Support\Img;
use App\Support\SeoOverlap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Etapa 4 (22.12.2026): 30 de localități noi, coada de orașe publicată, pagini „reparații parbrize + oraș”. */
class SeoWave4Test extends TestCase
{
    use RefreshDatabase;

    public function test_all_city_and_repair_pages_have_unique_complete_seo(): void
    {
        $this->seed();
        $sitemap = $this->get('/sitemap.xml')->getContent();
        $paths = City::query()->withPublicPage()->pluck('slug')->map(fn ($s) => '/inlocuire-parbriz-'.$s)
            ->merge(array_map(fn ($s) => '/reparatie-parbriz-'.$s, array_keys(config('repair-cities'))));
        $this->assertCount(72 + 16, $paths);

        $newSlugs = array_column(require database_path('data/city-pages-4.php'), 'slug');
        $seen = ['title' => [], 'desc' => [], 'h1' => []];
        foreach ($paths as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('#<title>(.*?)</title>#s', $html, $t);
            preg_match('#<meta name="description" content="([^"]*)"#', $html, $d);
            $this->assertSame(1, preg_match_all('#<h1[^>]*>(.*?)</h1>#s', $html, $h), $path);
            $title = html_entity_decode($t[1]);
            $desc = html_entity_decode($d[1]);
            if (str_starts_with($path, '/reparatie') || in_array(substr($path, 19), $newSlugs, true)) {
                $this->assertLessThanOrEqual(70, mb_strlen($title), $title);
                $this->assertGreaterThanOrEqual(110, mb_strlen($desc), $path);
                $this->assertLessThanOrEqual(165, mb_strlen($desc), $path);
            }
            $this->assertStringContainsString('<link rel="canonical" href="https://inlocuireparbriz.ro'.$path.'">', $html);
            $this->assertStringContainsString('https://inlocuireparbriz.ro'.$path.'</loc>', $sitemap);
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $ld);
            $types = implode(' ', array_map(fn ($j) => json_encode(json_decode($j, true, 512, JSON_THROW_ON_ERROR)), $ld[1]));
            foreach (['BreadcrumbList', 'Service', 'FAQPage'] as $type) {
                $this->assertStringContainsString('"'.$type.'"', $types, $path);
            }
            foreach (['title' => $title, 'desc' => $desc, 'h1' => trim($h[1][0])] as $k => $v) {
                $this->assertNotContains($v, $seen[$k], "duplicat {$k}: {$path}");
                $seen[$k][] = $v;
            }
        }
        $this->get('/reparatie-parbriz-oras-inexistent')->assertNotFound();
        $this->get('/reparatie-parbriz')->assertOk()->assertSee('/reparatie-parbriz-timisoara', false);
    }

    public function test_new_content_is_unique_and_does_not_promise_coverage(): void
    {
        $cities = require database_path('data/city-pages-4.php');
        $bodies = [];
        foreach ($cities as $c) {
            $this->assertCount(3, $c['sections'], $c['slug']);
            array_push($bodies, $c['intro'], ...array_column($c['sections'], 1), ...array_column($c['faq'], 1));
            $this->assertLessThanOrEqual(120, mb_strlen($c['primary']));
        }
        foreach (config('repair-cities') as $c) {
            array_push($bodies, $c['intro'], ...array_column($c['sections'], 1), ...array_column($c['faq'], 1));
        }
        $this->assertSame(count($bodies), count(array_unique($bodies)));
        $this->assertStringNotContainsString('marketplace', mb_strtolower(implode(' ', $bodies)));
        $this->seed();
        $this->get('/inlocuire-parbriz-voluntari')->assertSee('Disponibilitate confirmată la cerere');
        $this->get('/reparatie-parbriz-sibiu')->assertSee('Disponibilitate confirmată la cerere');
        $this->get('/reparatie-parbriz-bucuresti')->assertSee('Ateliere partenere active în București');
    }

    public function test_images_geo_and_queue(): void
    {
        $this->seed();
        $images = array_merge(array_column(require database_path('data/city-pages-4.php'), 'image'), array_column(config('repair-cities'), 'image'), array_column(config('repair-cities'), 'image2'));
        foreach (array_unique($images) as $slug) {
            $this->assertTrue(Img::exists($slug), $slug);
        }
        foreach (City::query()->withPublicPage()->pluck('slug') as $slug) {
            $this->assertArrayHasKey($slug, config('city-geo'));
        }
        $dej = City::query()->where('slug', 'dej')->firstOrFail();
        $this->assertSame('gherla', CityGeo::nearest($dej)->first()->slug);

        $this->assertSame(0, PublishQueueItem::query()->pending()->where('publishable_type', City::class)->count());
        $this->assertGreaterThan(0, PublishQueueItem::query()->pending()->count()); // modelele și articolele rămân zilnice
    }

    public function test_no_keyword_cannibalization(): void
    {
        $this->seed();
        $this->assertSame([], array_keys(SeoOverlap::conflicts()));
    }

    public function test_indexnow_command_lists_new_cities(): void
    {
        $this->seed();
        $this->artisan('seo:indexnow-today --dry-run')->expectsOutputToContain('inlocuire-parbriz-voluntari')->assertSuccessful();
    }
}

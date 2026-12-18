<?php

namespace Tests\Feature;

use App\Database\ResilientMySqlConnector;
use App\Models\City;
use App\Models\PublishQueueItem;
use App\Models\VehiclePage;
use App\Support\Img;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PDOException;
use Tests\TestCase;

/** Etapa 3 (18.12.2026): orașe și modele noi, articolul „parbriz heliomat”, conectorul MySQL cu reîncercare. */
class SeoWave3Test extends TestCase
{
    use RefreshDatabase;

    public function test_new_live_pages_render_with_seo_basics(): void
    {
        $this->seed();

        $paths = [
            '/inlocuire-parbriz-targu-mures', '/inlocuire-parbriz-drobeta-turnu-severin', '/inlocuire-parbriz-targoviste', '/inlocuire-parbriz-piatra-neamt',
            '/parbriz-auto/volkswagen/passat-b5', '/parbriz-auto/audi/a4-b7', '/parbriz-auto/bmw/seria-5-f10', '/parbriz-auto/opel/astra-g',
            '/parbriz-auto/peugeot/307', '/parbriz-auto/tesla/model-3', '/parbriz-auto/peugeot', '/parbriz-auto/tesla',
        ];
        $sitemap = $this->get('/sitemap.xml')->getContent();

        foreach ($paths as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('#<title>(.*?)</title>#s', $html, $t);
            preg_match('#<meta name="description" content="([^"]*)"#', $html, $d);
            $this->assertLessThanOrEqual(70, mb_strlen(html_entity_decode($t[1] ?? '')), "titlu prea lung: {$path}");
            $this->assertGreaterThanOrEqual(110, mb_strlen(html_entity_decode($d[1] ?? '')), "descriere prea scurtă: {$path}");
            $this->assertSame(1, preg_match_all('#<h1[\s>]#', $html), "un singur H1: {$path}");
            $this->assertStringContainsString('application/ld+json', $html);
            $this->assertStringContainsString('BreadcrumbList', $html);
            $this->assertStringContainsString('https://inlocuireparbriz.ro'.$path.'</loc>', $sitemap);
        }

        // Orașele noi folosesc fotografiile proprii (nu repetă hero-urile existente) și nu promit acoperire.
        $this->get('/inlocuire-parbriz-targu-mures')->assertSee('parbriz-autostrada-amurg-1280.webp', false)->assertSee('Disponibilitate confirmată la cerere');
    }

    public function test_queued_items_are_not_public_yet(): void
    {
        $this->seed();

        $this->get('/inlocuire-parbriz-tulcea')->assertNotFound();
        $this->get('/parbriz-auto/volvo/xc60')->assertNotFound();
        $this->get('/parbriz-auto/volvo')->assertNotFound(); // marca apare doar când are un model publicat
        $this->assertTrue(PublishQueueItem::query()->pending()->where('publishable_type', City::class)
            ->whereIn('publishable_id', City::query()->where('slug', 'tulcea')->pluck('id'))->exists());
        $this->assertTrue(PublishQueueItem::query()->pending()->where('publishable_type', VehiclePage::class)
            ->whereIn('publishable_id', VehiclePage::query()->where('model_slug', 'xc60')->pluck('id'))->exists());
    }

    public function test_heliomat_article_is_live_and_old_slug_redirects(): void
    {
        $this->seed();

        $this->get('/blog/parbriz-heliomat-banda-colorata')->assertOk()->assertSee('Parbriz heliomat')->assertSee('folie heliomată', false);
        $this->get('/blog/parbriz-banda-colorata-filtru-uv')->assertRedirect('/blog/parbriz-heliomat-banda-colorata');
    }

    public function test_every_referenced_image_exists_with_all_variants(): void
    {
        $data = require database_path('data/vehicle-models-3.php');
        $slugs = array_merge(array_column(require database_path('data/city-pages-3.php'), 'image'), array_column($data['models'], 'image'));

        foreach (array_unique($slugs) as $slug) {
            $this->assertTrue(Img::exists($slug), "imagine lipsă din config/images.php: {$slug}");
            foreach (['-720.webp', '-1280.webp', '-og.jpg'] as $suffix) {
                $this->assertFileExists(public_path('assets/img/foto/'.$slug.$suffix));
            }
        }
    }

    public function test_mysql_connector_retries_only_transient_errors(): void
    {
        $this->assertTrue(ResilientMySqlConnector::isTransient(new PDOException('SQLSTATE[HY000] [2002] Operation not permitted')));
        $this->assertTrue(ResilientMySqlConnector::isTransient(new PDOException('SQLSTATE[HY000] [1040] Too many connections')));
        $this->assertFalse(ResilientMySqlConnector::isTransient(new PDOException("SQLSTATE[HY000] [1045] Access denied for user 'x'")));
        $this->assertInstanceOf(ResilientMySqlConnector::class, app('db.connector.mysql'));
    }
}

<?php

use App\Models\City;
use App\Models\VehiclePage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * SEO etapa 3 (18.12.2026): 16 orașe noi, 3 mărci și 14 modele noi, articolul „parbriz heliomat”.
 * Sursa: database/data/city-pages-3.php, database/data/vehicle-models-3.php (volume DataForSEO, 18.12.2026).
 * Doar aditiv și reluabil: ce există deja nu se suprascrie (conținutul editat din admin rămâne neatins).
 * Elementele `now` se publică imediat; restul intră în `publish_queue` (poziții 101+, după coada existentă).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('vehicle_pages') || ! Schema::hasTable('publish_queue') || ! Schema::hasTable('cities')) {
            return;
        }

        DB::transaction(function () {
            $queue = array_merge($this->cities(), $this->vehicles());
            $this->retargetHeliomat();

            $now = now();
            foreach ($queue as [$type, $id, $position]) {
                DB::table('publish_queue')->insertOrIgnore([
                    'publishable_type' => $type, 'publishable_id' => $id, 'position' => $position,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        });

        \App\Support\Navigation::forget();
    }

    /** @return array<int,array{0:class-string,1:int,2:int}> */
    private function cities(): array
    {
        $now = now();
        $queue = [];
        $position = 101;

        foreach (require database_path('data/city-pages-3.php') as $c) {
            $live = (bool) ($c['now'] ?? false);
            $existing = DB::table('cities')->where('slug', $c['slug'])->first();
            if ($existing && ($existing->is_published || filled($existing->intro ?? null))) {
                continue; // există deja conținut (din admin sau dintr-o rulare anterioară)
            }

            $data = [
                'name' => $c['name'], 'county' => $c['county'], 'region' => $c['region'], 'coverage' => 'on_request',
                'is_published' => $live, 'is_active' => true, 'sort_order' => $c['sort'],
                'primary_keyword' => $c['primary'],
                'secondary_keywords' => json_encode($c['secondary'], JSON_UNESCAPED_UNICODE),
                'search_volume' => $c['volume'],
                'seo_title' => "Parbrize {$c['name']}: înlocuire și montaj | inlocuireparbriz.ro",
                'meta_description' => "Parbrize {$c['name']}: înlocuire și reparație parbriz, ofertă pe varianta corectă de sticlă (senzor, cameră, încălzire) prin ateliere partenere verificate.",
                'h1' => "Înlocuire parbriz în {$c['name']}",
                'intro' => $c['intro'],
                'areas' => json_encode($c['areas'], JSON_UNESCAPED_UNICODE),
                'sections' => json_encode(array_map(fn ($s) => ['heading' => $s[0], 'body' => $s[1]], $c['sections']), JSON_UNESCAPED_UNICODE),
                'faq' => json_encode(array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $c['faq']), JSON_UNESCAPED_UNICODE),
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('cities', 'image')) {
                $data['image'] = $c['image'] ?? null;
            }
            if (Schema::hasColumn('cities', 'published_at')) {
                $data['published_at'] = $live ? $now : null;
            }

            if ($existing) {
                DB::table('cities')->where('id', $existing->id)->update($data);
                $id = $existing->id;
            } else {
                $id = DB::table('cities')->insertGetId($data + ['slug' => $c['slug'], 'created_at' => $now]);
            }
            if (! $live) {
                $queue[] = [City::class, $id, $position + (int) $c['sort']];
            }
        }

        return $queue;
    }

    /** @return array<int,array{0:class-string,1:int,2:int}> */
    private function vehicles(): array
    {
        $now = now();
        $queue = [];
        $data = require database_path('data/vehicle-models-3.php');
        $short = ['volkswagen' => 'VW'];

        // Mărcile noi: publicate doar dacă au cel puțin un model publicat imediat.
        $brandsNow = collect($data['models'])->where('now', true)->pluck('brand')->unique()->all();
        foreach ($data['brands'] as $b) {
            if (DB::table('vehicle_pages')->where('brand_slug', $b['brand_slug'])->whereNull('model_slug')->exists()) {
                continue;
            }
            $live = in_array($b['brand_slug'], $brandsNow, true);
            DB::table('vehicle_pages')->insert([
                'kind' => 'brand', 'brand_slug' => $b['brand_slug'], 'brand_name' => $b['brand_name'], 'model_slug' => null, 'model_name' => null,
                'h1' => $b['h1'], 'seo_title' => $b['seo_title'], 'meta_description' => $b['meta_description'],
                'primary_keyword' => $b['primary_keyword'], 'secondary_keywords' => json_encode($b['secondary_keywords'], JSON_UNESCAPED_UNICODE),
                'search_volume' => $b['search_volume'], 'intro' => $b['intro'],
                'sections' => json_encode(array_map(fn ($s) => ['heading' => $s[0], 'body' => $s[1]], $b['sections']), JSON_UNESCAPED_UNICODE),
                'faq' => json_encode(array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $b['faq']), JSON_UNESCAPED_UNICODE),
                'sort_order' => $b['sort_order'], 'is_published' => $live, 'published_at' => $live ? $now : null,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        foreach ($data['models'] as $m) {
            if (DB::table('vehicle_pages')->where('brand_slug', $m['brand'])->where('model_slug', $m['slug'])->exists()) {
                continue;
            }
            $brandName = DB::table('vehicle_pages')->where('brand_slug', $m['brand'])->whereNull('model_slug')->value('brand_name') ?? ucfirst($m['brand']);
            $titleBrand = $short[$m['brand']] ?? $brandName;
            $live = (bool) ($m['now'] ?? false);
            $id = DB::table('vehicle_pages')->insertGetId([
                'kind' => 'model', 'brand_slug' => $m['brand'], 'brand_name' => $brandName,
                'model_slug' => $m['slug'], 'model_name' => $m['name'], 'years' => $m['years'], 'bodies' => $m['bodies'],
                'h1' => "Parbriz {$brandName} {$m['name']}: variante, preț și înlocuire",
                'seo_title' => "Parbriz {$titleBrand} {$m['name']}: variante și preț | inlocuireparbriz.ro",
                'meta_description' => "Parbriz {$brandName} {$m['name']}".(mb_strlen($m['years']) <= 20 ? " ({$m['years']})" : '').': ce variante există — senzor de ploaie, încălzire, cameră — cum o afli pe a ta și cum primești oferta corectă.',
                'primary_keyword' => $m['primary'], 'secondary_keywords' => json_encode($m['secondary'], JSON_UNESCAPED_UNICODE),
                'search_volume' => $m['volume'], 'intro' => $m['intro'],
                'variants' => json_encode($m['variants'], JSON_UNESCAPED_UNICODE), 'adas' => $m['adas'],
                'sections' => json_encode(array_map(fn ($s) => ['heading' => $s[0], 'body' => $s[1]], $m['sections']), JSON_UNESCAPED_UNICODE),
                'faq' => json_encode(array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $m['faq']), JSON_UNESCAPED_UNICODE),
                'image' => $m['image'] ?? null, 'sort_order' => $live ? 5 : (100 + (int) ($m['queue'] ?? 0)),
                'is_published' => $live, 'published_at' => $live ? $now : null,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            if (! $live) {
                $queue[] = [VehiclePage::class, $id, (int) $m['queue']];
            }
        }

        return $queue;
    }

    /**
     * Articolul despre banda colorată (programat pentru 22.03.2027) țintea „parbriz banda colorata” (fără volum).
     * Termenul căutat e „parbriz heliomat” (480/lună) + „folie heliomata parbriz” (390/lună): îl retargetăm și îl publicăm acum.
     * Se aplică doar cât timp articolul nu e încă vizibil (published_at în viitor), ca să nu schimbăm un URL indexat.
     */
    private function retargetHeliomat(): void
    {
        if (! Schema::hasTable('posts')) {
            return;
        }
        $post = DB::table('posts')->where('slug', 'parbriz-banda-colorata-filtru-uv')->first();
        if (! $post || ($post->published_at && now()->greaterThanOrEqualTo($post->published_at))
            || DB::table('posts')->where('slug', 'parbriz-heliomat-banda-colorata')->exists()) {
            return;
        }

        $intro = <<<'MD'
„Parbriz heliomat” este denumirea folosită în ateliere și în anunțuri pentru parbrizul cu **bandă colorată** (bandă parasolar) în partea de sus: o fâșie de sticlă mai închisă la culoare, integrată în parbriz din fabrică, care reduce strălucirea soarelui. Nu e o folie lipită ulterior, ci face parte din folia intermediară a sticlei laminate, așa că nu se zgârie și nu se dezlipește.

## Parbriz heliomat sau folie heliomată?

- **Parbrizul heliomat** are banda colorată din fabrică. Dacă mașina ta a venit așa, parbrizul nou trebuie să aibă aceeași bandă — altfel diferența se vede imediat, iar codul sticlei e altul.
- **Folia heliomată** este o folie autoadezivă aplicată ulterior pe partea de sus a unui parbriz fără bandă. Aplicarea foliilor pe parbriz este strict reglementată: înainte să montezi una, verifică regulile în vigoare la RAR, ca să nu ai probleme la ITP sau în trafic.

Dacă vrei bandă colorată pe un parbriz care urmează oricum să fie schimbat, întreabă la ofertă dacă există varianta „heliomat” pentru mașina ta: la multe modele există, cu aceleași suporturi pentru senzori și cameră.

MD;

        DB::table('posts')->where('id', $post->id)->update([
            'slug' => 'parbriz-heliomat-banda-colorata',
            'title' => 'Parbriz heliomat: ce este banda colorată și cum alegi varianta corectă',
            'primary_keyword' => 'parbriz heliomat',
            'secondary_keywords' => json_encode(['folie heliomata parbriz', 'parbriz cu banda colorata', 'parbriz banda parasolar', 'parbriz cu filtru uv'], JSON_UNESCAPED_UNICODE),
            'search_volume' => 870,
            'seo_title' => 'Parbriz heliomat: ce este banda colorată | inlocuireparbriz.ro',
            'meta_description' => 'Parbriz heliomat sau folie heliomată? Ce este banda colorată de pe parbriz, cum afli dacă mașina ta o are și ce spui la comandă ca să primești sticla potrivită.',
            'excerpt' => 'Parbrizul heliomat are o bandă colorată în partea de sus, integrată din fabrică. Iată prin ce diferă de folia heliomată și cum alegi varianta corectă la înlocuire.',
            'body' => $intro.$post->body,
            'image' => 'soare-prin-parbriz-habitaclu',
            'published_at' => now(),
            'updated_at' => now(),
        ]);

        // Fără 404 pentru linkul vechi, dacă a apucat să fie distribuit.
        if (Schema::hasTable('redirects') && ! DB::table('redirects')->where('from_path', '/blog/parbriz-banda-colorata-filtru-uv')->exists()) {
            DB::table('redirects')->insert([
                'from_path' => '/blog/parbriz-banda-colorata-filtru-uv', 'to_path' => '/blog/parbriz-heliomat-banda-colorata', 'status_code' => 301,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Intenționat gol: nu ștergem conținut.
    }
};

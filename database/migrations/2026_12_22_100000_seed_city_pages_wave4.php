<?php

use App\Models\City;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * SEO etapa 4 (22.12.2026), la cererea proprietarului: pagini pentru toate orașele cu căutări reale.
 * 1. 30 de localități noi (database/data/city-pages-4.php), publicate imediat.
 * 2. Orașele rămase în coada zilnică se publică acum (coada continuă cu modelele auto și articolele).
 * 3. Cuvinte secundare mutate de pe orașul vecin pe pagina nouă (anti-canibalizare).
 * Doar aditiv și reluabil: conținutul existent nu se suprascrie.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cities') || ! Schema::hasTable('publish_queue')) {
            return;
        }

        DB::transaction(function () {
            $this->newCities();
            $this->publishQueuedCities();
            $this->moveKeyword('deva', 'parbrize hunedoara');
            $this->moveKeyword('resita', 'parbrize caransebes');
        });

        \App\Support\Navigation::forget();
    }

    private function newCities(): void
    {
        $now = now();
        foreach (require database_path('data/city-pages-4.php') as $c) {
            $existing = DB::table('cities')->where('slug', $c['slug'])->first();
            if ($existing && ($existing->is_published || filled($existing->intro ?? null))) {
                continue;
            }
            $data = [
                'name' => $c['name'], 'county' => $c['county'], 'region' => $c['region'], 'coverage' => 'on_request',
                'is_published' => true, 'is_active' => true, 'sort_order' => $c['sort'],
                'primary_keyword' => $c['primary'],
                'secondary_keywords' => json_encode($c['secondary'], JSON_UNESCAPED_UNICODE),
                'search_volume' => $c['volume'],
                'seo_title' => "Parbrize {$c['name']}: înlocuire și montaj | inlocuireparbriz.ro",
                'meta_description' => $c['meta'],
                'h1' => "Înlocuire parbriz în {$c['name']}",
                'intro' => $c['intro'],
                'areas' => json_encode($c['areas'], JSON_UNESCAPED_UNICODE),
                'sections' => json_encode(array_map(fn ($s) => ['heading' => $s[0], 'body' => $s[1]], $c['sections']), JSON_UNESCAPED_UNICODE),
                'faq' => json_encode(array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $c['faq']), JSON_UNESCAPED_UNICODE),
                'image' => $c['image'],
                'updated_at' => $now,
            ];
            $existing
                ? DB::table('cities')->where('id', $existing->id)->update($data)
                : DB::table('cities')->insert($data + ['slug' => $c['slug'], 'created_at' => $now]);
        }
    }

    private function publishQueuedCities(): void
    {
        $now = now();
        $items = DB::table('publish_queue')->where('publishable_type', City::class)->whereNull('published_at');
        $ids = (clone $items)->pluck('publishable_id');
        DB::table('cities')->whereIn('id', $ids)->update(['is_published' => true, 'is_active' => true, 'updated_at' => $now]);
        // „manual” = nu consumă locul zilnic al publicării automate.
        $items->update(['published_at' => $now, 'note' => 'manual', 'updated_at' => $now]);
    }

    private function moveKeyword(string $slug, string $keyword): void
    {
        $city = DB::table('cities')->where('slug', $slug)->first();
        $list = $city ? (array) json_decode((string) $city->secondary_keywords, true) : [];
        if (in_array($keyword, $list, true)) {
            DB::table('cities')->where('id', $city->id)->update([
                'secondary_keywords' => json_encode(array_values(array_diff($list, [$keyword])), JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    public function down(): void
    {
        // Conținut editabil din admin: nu se șterge automat.
    }
};

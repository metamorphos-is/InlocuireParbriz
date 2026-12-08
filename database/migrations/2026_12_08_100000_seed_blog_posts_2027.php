<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Calendarul editorial 2027 (08.12.2026): 52 de articole, câte unul pe săptămână (luni, 07:00 ora României),
 * între 14.12.2026 și 06.12.2027. Sunt inserate cu is_published = true și published_at în viitor:
 * scope-ul Post::published() le ascunde (404, în afara sitemap-ului și a listelor) până în ziua lor.
 * Doar aditiv și reluabil: un slug existent nu e modificat (conținutul editat din admin rămâne neatins).
 * Sursa: database/data/blog-posts-2027.php (generat din docs/seo/blog-2027/, validat cu merge.mjs).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('posts')) {
            return;
        }

        $now = now();
        foreach (require database_path('data/blog-posts-2027.php') as $p) {
            if (DB::table('posts')->where('slug', $p['slug'])->exists()) {
                continue;
            }
            DB::table('posts')->insert([
                'title' => $p['title'], 'slug' => $p['slug'], 'category' => $p['category'], 'excerpt' => $p['excerpt'], 'body' => $p['body'],
                'primary_keyword' => $p['primary_keyword'], 'secondary_keywords' => json_encode($p['secondary_keywords'] ?? [], JSON_UNESCAPED_UNICODE),
                'search_volume' => $p['search_volume'], 'seo_title' => $p['seo_title'], 'meta_description' => $p['meta_description'],
                'faq' => json_encode($p['faq'], JSON_UNESCAPED_UNICODE), 'related_service' => $p['related_service'],
                'author' => 'Echipa inlocuireparbriz.ro', 'image' => $p['image'] ?? null,
                'is_published' => true,
                'published_at' => Carbon::parse($p['date'].' 07:00', 'Europe/Bucharest')->utc(),
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Intenționat gol: nu ștergem conținut.
    }
};

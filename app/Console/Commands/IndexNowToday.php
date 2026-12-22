<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\VehiclePage;
use App\Support\Seo;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Trimite la IndexNow (Bing, Yandex, Seznam …) paginile care au apărut azi:
 * articolele programate (published_at azi) și paginile publicate azi din coada zilnică.
 * Cheia e publică prin definiție: fișierul public/{KEY}.txt.
 */
class IndexNowToday extends Command
{
    public const KEY = 'b0b524391d3dbc6e41e5f345fd58a377';

    protected $signature = 'seo:indexnow-today {--dry-run}';

    protected $description = 'Anunță prin IndexNow paginile publicate azi (ora României).';

    public function handle(): int
    {
        $start = Carbon::now('Europe/Bucharest')->startOfDay()->utc();
        $end = Carbon::now('Europe/Bucharest')->endOfDay()->utc();

        $urls = Post::query()->published()->whereBetween('published_at', [$start, $end])->get()->map(fn ($p) => Seo::canonical('blog/'.$p->slug));
        try {
            $urls = $urls->merge(VehiclePage::query()->published()->whereBetween('published_at', [$start, $end])->get()->map(fn ($v) => Seo::canonical($v->path())));
        } catch (\Throwable) {
            // tabelul poate lipsi pe o instalare veche
        }
        // Orașele nu au published_at: updated_at se schimbă la publicare și la editarea conținutului.
        $urls = $urls->merge(\App\Models\City::query()->withPublicPage()->whereBetween('updated_at', [$start, $end])->get()->map(fn ($c) => Seo::canonical('inlocuire-parbriz-'.$c->slug)));
        $urls = $urls->unique()->values();
        if ($urls->isEmpty()) {
            $this->info('Nimic publicat azi.');

            return self::SUCCESS;
        }
        $urls->push(Seo::canonical('blog'), Seo::canonical('sitemap.xml'));

        if ($this->option('dry-run')) {
            $this->line($urls->implode(PHP_EOL));

            return self::SUCCESS;
        }

        $res = Http::timeout(20)->post('https://api.indexnow.org/indexnow', [
            'host' => parse_url(Seo::canonical('/'), PHP_URL_HOST),
            'key' => self::KEY,
            'keyLocation' => Seo::canonical(self::KEY.'.txt'),
            'urlList' => $urls->all(),
        ]);
        Log::info('IndexNow '.$res->status().': '.$urls->implode(' '));
        $this->info('IndexNow '.$res->status());

        return self::SUCCESS;
    }
}

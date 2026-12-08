<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadEvent;
use App\Models\Provider;
use App\Models\SiteSetting;
use App\Services\Notifications\LeadNotifier;
use App\Support\SettingSecret;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Link scurt de cerere (/c/{token}): furnizorul vede cererea fără datele de contact,
 * plătește prin Stripe Checkout și primește exclusiv datele clientului.
 * Setări în site_settings.lead_unlock: default_price, auto_send, auto_send_max, stripe_secret, stripe_webhook_secret.
 */
class LeadUnlockService
{
    private const STRIPE = 'https://api.stripe.com/v1/';

    public static function settings(): array
    {
        return (array) SiteSetting::getValue('lead_unlock', []);
    }

    public static function defaultPrice(): float
    {
        $p = (float) (self::settings()['default_price'] ?? 0);

        return $p > 0 ? $p : 50.0;
    }

    public static function stripeReady(): bool
    {
        return self::secret('stripe_secret') !== '';
    }

    private static function secret(string $key): string
    {
        return trim((string) (SettingSecret::reveal(self::settings()[$key] ?? null) ?? ''));
    }

    public function price(Lead $lead): float
    {
        return (float) ($lead->unlock_price ?: self::defaultPrice());
    }

    public function link(Lead $lead): string
    {
        if (! $lead->unlock_token) {
            do {
                $token = Str::random(8);
            } while (Lead::query()->where('unlock_token', $token)->exists());
            $lead->forceFill(['unlock_token' => $token])->save();
        }

        return url('/c/'.$lead->unlock_token);
    }

    public function ownerLink(Lead $lead): string
    {
        return url('/c/'.$lead->unlock_token.'/'.$lead->paid_owner_key);
    }

    /** Trimite linkul prin SMS la un număr (furnizor sau nu). Prețul gol = cel implicit. */
    public function send(Lead $lead, string $phone, ?float $price = null, ?int $providerId = null, ?int $userId = null): bool
    {
        if ($lead->isPaid()) {
            throw new RuntimeException('Cererea e deja achitată și nu mai poate fi trimisă.');
        }
        if ($price !== null && $price > 0) {
            $lead->unlock_price = $price;
        } elseif (! $lead->unlock_price) {
            $lead->unlock_price = self::defaultPrice();
        }
        $lead->link_sent_at = now();
        $lead->save();

        $ok = $this->sms($lead, $phone, 'lead.link_sms', $this->link($lead));

        LeadEvent::query()->create([
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'type' => 'link_sent',
            'payload' => ['phone' => $phone, 'provider_id' => $providerId, 'price' => (float) $lead->unlock_price, 'sms' => $ok],
        ]);

        return $ok;
    }

    /** Furnizorii activi care acoperă orașul (și sectorul, dacă e setat) cererii. */
    public function matchingProviders(Lead $lead)
    {
        if (! $lead->city_id) {
            return collect();
        }

        return Provider::query()
            ->where('status', 'active')
            ->whereNotNull('phone')->where('phone', '!=', '')
            ->whereHas('coverage', function ($q) use ($lead) {
                $q->where('city_id', $lead->city_id)
                    ->when($lead->sector_id, fn ($q) => $q->where(fn ($q) => $q->whereNull('sector_id')->orWhere('sector_id', $lead->sector_id)));
            })
            ->get();
    }

    /** Trimitere automată la lead nou, dacă e activată din setări. */
    public function autoSend(Lead $lead): int
    {
        $s = self::settings();
        if (! filter_var($s['auto_send'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return 0;
        }
        $max = max(1, (int) ($s['auto_send_max'] ?? 5));
        $sent = 0;
        foreach ($this->matchingProviders($lead)->take($max) as $provider) {
            try {
                $this->send($lead, (string) $provider->phone, null, $provider->id);
                $sent++;
            } catch (Throwable $e) {
                Log::warning('Auto-send link failed', ['lead' => $lead->reference, 'error' => $e->getMessage()]);
            }
        }

        return $sent;
    }

    /** Pornește plata Stripe Checkout; întoarce URL-ul Stripe. */
    public function checkout(Lead $lead): string
    {
        if ($lead->isPaid()) {
            throw new RuntimeException('Cererea a fost deja preluată.');
        }
        $secret = self::secret('stripe_secret');
        if ($secret === '') {
            throw new RuntimeException('Plata online nu este configurată încă.');
        }
        $base = url('/c/'.$lead->unlock_token);
        $res = Http::asForm()->timeout(20)->withToken($secret)->post(self::STRIPE.'checkout/sessions', [
            'mode' => 'payment',
            'locale' => 'ro',
            'client_reference_id' => (string) $lead->id,
            'metadata' => ['lead_id' => $lead->id, 'token' => $lead->unlock_token],
            'phone_number_collection' => ['enabled' => 'true'],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'ron',
                    'unit_amount' => (int) round($this->price($lead) * 100),
                    'product_data' => ['name' => 'Date client cerere '.$lead->reference],
                ],
            ]],
            'success_url' => $base.'?plata={CHECKOUT_SESSION_ID}',
            'cancel_url' => $base,
        ]);
        if (! $res->successful() || ! $res->json('url')) {
            Log::error('Stripe checkout failed', ['lead' => $lead->reference, 'status' => $res->status(), 'body' => $res->body()]);
            throw new RuntimeException('Nu am putut porni plata. Încearcă din nou.');
        }

        return (string) $res->json('url');
    }

    /**
     * Confirmă o sesiune Stripe (la întoarcere sau din webhook). Întoarce lead-ul dacă plata
     * aparține acestei sesiuni; dacă altcineva a plătit primul, rambursează automat.
     */
    public function confirm(string $sessionId): ?Lead
    {
        $secret = self::secret('stripe_secret');
        if ($secret === '' || ! str_starts_with($sessionId, 'cs_')) {
            return null;
        }
        $res = Http::timeout(20)->withToken($secret)->get(self::STRIPE.'checkout/sessions/'.urlencode($sessionId));
        if (! $res->successful()) {
            return null;
        }

        return $this->applySession((array) $res->json());
    }

    public function applySession(array $s): ?Lead
    {
        if (($s['payment_status'] ?? '') !== 'paid') {
            return null;
        }
        $leadId = (int) ($s['metadata']['lead_id'] ?? 0);
        $sessionId = (string) ($s['id'] ?? '');

        $result = DB::transaction(function () use ($leadId, $sessionId, $s) {
            $lead = Lead::query()->lockForUpdate()->find($leadId);
            if (! $lead || $lead->unlock_token !== ($s['metadata']['token'] ?? null)) {
                return [null, false];
            }
            if ($lead->isPaid()) {
                return [$lead, $lead->stripe_session_id !== $sessionId];
            }
            $lead->forceFill([
                'paid_at' => now(),
                'paid_amount' => ((int) ($s['amount_total'] ?? 0)) / 100,
                'paid_phone' => $s['customer_details']['phone'] ?? null,
                'paid_email' => $s['customer_details']['email'] ?? null,
                'paid_owner_key' => Str::random(24),
                'stripe_session_id' => $sessionId,
                'status' => in_array($lead->status, ['noua', 'in_analiza'], true) ? 'atribuita' : $lead->status,
            ])->save();
            LeadEvent::query()->create([
                'lead_id' => $lead->id,
                'type' => 'unlock_paid',
                'payload' => ['amount' => $lead->paid_amount, 'phone' => $lead->paid_phone, 'session' => $sessionId],
            ]);

            return [$lead, 'new'];
        });

        [$lead, $state] = $result;
        if (! $lead) {
            return null;
        }
        if ($state === true) {
            // Altcineva a plătit înainte: rambursăm această plată.
            $this->refund($s, $lead);

            return null;
        }
        if ($state === 'new' && $lead->paid_phone) {
            try {
                $this->sms($lead, $lead->paid_phone, 'lead.link_paid_sms', $this->ownerLink($lead));
            } catch (Throwable $e) {
                Log::warning('Paid SMS failed', ['lead' => $lead->reference, 'error' => $e->getMessage()]);
            }
        }

        return $lead;
    }

    private function sms(Lead $lead, string $phone, string $templateKey, string $link): bool
    {
        return app(LeadNotifier::class)->sendLinkSms($lead, $phone, $templateKey, $link);
    }

    private function refund(array $s, Lead $lead): void
    {
        $pi = (string) ($s['payment_intent'] ?? '');
        if ($pi === '') {
            return;
        }
        $res = Http::asForm()->timeout(20)->withToken(self::secret('stripe_secret'))
            ->withHeaders(['Idempotency-Key' => 'refund-'.$pi])
            ->post(self::STRIPE.'refunds', ['payment_intent' => $pi]);
        LeadEvent::query()->create([
            'lead_id' => $lead->id,
            'type' => 'unlock_refunded',
            'payload' => ['session' => $s['id'] ?? null, 'ok' => $res->successful()],
        ]);
    }

    public static function verifyWebhook(string $payload, string $header): bool
    {
        $secret = self::secret('stripe_webhook_secret');
        if ($secret === '' || $header === '') {
            return false;
        }
        $parts = [];
        foreach (explode(',', $header) as $kv) {
            [$k, $v] = array_pad(explode('=', trim($kv), 2), 2, '');
            $parts[$k][] = $v;
        }
        $t = (int) ($parts['t'][0] ?? 0);
        if (! $t || abs(time() - $t) > 300) {
            return false;
        }
        $expected = hash_hmac('sha256', $t.'.'.$payload, $secret);
        foreach ($parts['v1'] ?? [] as $sig) {
            if (hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }
}

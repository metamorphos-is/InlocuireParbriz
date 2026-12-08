<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\SiteSetting;
use App\Services\LeadUnlockService;
use App\Support\SettingSecret;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LeadUnlockTest extends TestCase
{
    use RefreshDatabase;

    private function lead(): Lead
    {
        return Lead::create([
            'customer_name' => 'Maria Ionescu', 'phone' => '0722111222', 'email' => 'maria@ex.ro',
            'address_text' => 'Str. Lalelelor 5', 'description' => 'Tablou vechi, sunati la 0733 444 555', 'status' => 'noua',
        ]);
    }

    private function stripeSession(Lead $lead, string $id): array
    {
        return ['id' => $id, 'payment_status' => 'paid', 'amount_total' => 5000, 'payment_intent' => 'pi_'.$id,
            'metadata' => ['lead_id' => (string) $lead->id, 'token' => $lead->unlock_token],
            'customer_details' => ['phone' => '+40744000111', 'email' => 'f@ex.ro']];
    }

    public function test_flow_link_pay_exclusive_refund(): void
    {
        SiteSetting::setValue('lead_unlock', ['default_price' => 50, 'stripe_secret' => SettingSecret::protect('sk_test_x')]);
        $lead = $this->lead();
        $svc = app(LeadUnlockService::class);
        $url = $svc->link($lead);
        $path = parse_url($url, PHP_URL_PATH);

        $r = $this->get($path)->assertOk()->assertSee('Vezi datele clientului')->assertSee('Cum funcționează')
            ->assertDontSee('0722111222')->assertDontSee('Maria Ionescu')->assertDontSee('0733 444 555');
        $this->assertStringContainsString('noindex', $r->headers->get('X-Robots-Tag'));

        Http::fake([
            'api.stripe.com/v1/checkout/sessions/cs_A' => Http::response($this->stripeSession($lead, 'cs_A')),
            'api.stripe.com/v1/checkout/sessions/cs_B' => Http::response($this->stripeSession($lead, 'cs_B')),
            'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_A', 'url' => 'https://checkout.stripe.com/x']),
            'api.stripe.com/v1/refunds' => Http::response(['id' => 're_1']),
            '*' => Http::response([]),
        ]);

        $this->post($path.'/plata')->assertRedirect('https://checkout.stripe.com/x');

        $owner = $this->get($path.'?plata=cs_A');
        $lead->refresh();
        $this->assertNotNull($lead->paid_at);
        $this->assertSame('+40744000111', $lead->paid_phone);
        $owner->assertRedirect($svc->ownerLink($lead));
        $this->get(parse_url($svc->ownerLink($lead), PHP_URL_PATH))->assertOk()->assertSee('0722111222')->assertSee('Maria Ionescu');

        // Alt furnizor, fără cheie: cerere preluată, fără date.
        $this->get($path)->assertOk()->assertSee('Cerere preluată')->assertDontSee('0722111222');

        // A doua plată simultană e rambursată.
        $this->assertNull($svc->confirm('cs_B'));
        Http::assertSent(fn ($req) => str_contains($req->url(), '/refunds') && $req['payment_intent'] === 'pi_cs_B');

        // Cererea achitată nu se mai poate trimite.
        $this->expectException(\RuntimeException::class);
        $svc->send($lead, '0700000000');
    }
}

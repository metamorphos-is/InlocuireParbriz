<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\LeadUnlockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/** Pagina privată a unei cereri (/c/{token}): fără indexare, datele clientului doar după plată. */
class LeadLinkController extends Controller
{
    public function show(Request $request, string $token, ?string $key = null): Response
    {
        $lead = Lead::query()->with(['category', 'city', 'sector'])->where('unlock_token', $token)->firstOrFail();
        $svc = app(LeadUnlockService::class);
        $cookie = 'lk_'.$token;

        if ($sid = (string) $request->query('plata', '')) {
            $paid = $svc->confirm($sid);
            if ($paid && $paid->stripe_session_id === $sid) {
                return redirect($svc->ownerLink($paid))->withCookie(cookie($cookie, $paid->paid_owner_key, 60 * 24 * 365));
            }
            $lead->refresh();
        }

        $ownerKey = $key ?? (string) $request->cookie($cookie, '');
        $isOwner = $lead->isPaid() && $ownerKey !== '' && hash_equals((string) $lead->paid_owner_key, $ownerKey);

        $response = response()->view('lead-link', [
            'lead' => $lead,
            'isOwner' => $isOwner,
            'taken' => $lead->isPaid() && ! $isOwner,
            'price' => $svc->price($lead),
            'description' => $isOwner ? (string) $lead->description : self::mask((string) $lead->description),
            'details' => self::details($lead),
            'payReady' => LeadUnlockService::stripeReady(),
            'brand' => config('app.name'),
            'error' => session('pay_error'),
        ]);
        if ($isOwner && $key) {
            $response->withCookie(cookie($cookie, $key, 60 * 24 * 365));
        }

        return self::private($response);
    }

    public function pay(string $token)
    {
        $lead = Lead::query()->where('unlock_token', $token)->firstOrFail();
        try {
            return redirect()->away(app(LeadUnlockService::class)->checkout($lead));
        } catch (Throwable $e) {
            return redirect('/c/'.$token)->with('pay_error', $e->getMessage());
        }
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        if (! LeadUnlockService::verifyWebhook($payload, (string) $request->header('Stripe-Signature'))) {
            return response('invalid', 400);
        }
        $event = json_decode($payload, true) ?: [];
        if (in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            try {
                app(LeadUnlockService::class)->applySession((array) ($event['data']['object'] ?? []));
            } catch (Throwable $e) {
                Log::error('Stripe webhook failed', ['error' => $e->getMessage()]);

                return response('error', 500);
            }
        }

        return response('ok');
    }

    /** Detalii publice ale cererii (fără date de contact). @return array<string,string> */
    private static function details(Lead $lead): array
    {
        $features = is_array($lead->glass_features) ? implode(', ', $lead->glass_features) : '';

        return array_filter([
            'Mașină' => trim($lead->vehicle_brand.' '.$lead->vehicle_model.' '.$lead->vehicle_year),
            'Serie șasiu (VIN)' => (string) $lead->vehicle_vin,
            'Tip geam' => (string) $lead->glass_type,
            'Dotări geam' => $features,
            'Loc montaj' => (string) $lead->service_location_type,
            'Dată preferată' => $lead->preferred_date ? $lead->preferred_date->format('d.m.Y').' '.$lead->preferred_time : (string) $lead->preferred_time,
            'Program preferat' => (string) $lead->preferred_schedule,
            'CASCO' => $lead->insurance_casco ? 'Da' : '',
        ], fn ($v) => trim((string) $v) !== '');
    }

    /** Ascunde telefoane / emailuri scrise de client în descriere. */
    public static function mask(string $text): string
    {
        $text = preg_replace('/[\w.+-]+@[\w-]+\.[\w.]+/u', '[email ascuns]', $text) ?? $text;

        return preg_replace('/(\+?\d[\d\s.\-\/]{7,}\d)/', '[telefon ascuns]', $text) ?? $text;
    }

    private static function private(Response $r): Response
    {
        $r->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        $r->headers->set('Referrer-Policy', 'no-referrer');
        $r->headers->set('Cache-Control', 'private, no-store');

        return $r;
    }
}

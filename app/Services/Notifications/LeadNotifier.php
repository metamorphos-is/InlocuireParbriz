<?php

namespace App\Services\Notifications;

use App\Models\Lead;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\Provider;
use App\Models\SiteSetting;
use App\Services\Sms\SmsoClient;
use App\Support\SettingSecret;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadNotifier
{
    public function notifyProviderAssigned(Lead $lead, Provider $provider): void
    {
        $phone = $provider->phone ?: optional($provider->user)->phone;
        $email = $provider->email ?: optional($provider->user)->email;

        $vars = $this->vars($lead, $provider);

        if ($phone) {
            $this->sendSms('lead.provider_sms', $phone, $vars, $lead->id);
        }

        if ($email) {
            $this->sendEmail('lead.provider_email', $email, $vars, $lead->id, $this->providerLayout($lead));
        }
    }

    public const DEFAULT_ADMIN_EMAIL = 'vornicugabi96@gmail.com';

    public ?string $lastError = null;

    /** Email de test din admin (Setări site): un exemplu de „cerere nouă”, cu date fictive. Întoarce adresele la care a plecat. */
    public function sendTestEmail(): array
    {
        $lead = $this->sampleLead();
        $sent = [];
        foreach (self::adminRecipients() as $to) {
            $layout = array_merge($this->adminLayout($lead), [
                'kicker' => 'Email de test',
                'note' => 'Acesta este un mesaj de test trimis din admin → Setări site. Datele sunt fictive.',
            ]);
            if ($this->sendEmail('lead.admin_email', $to, $this->vars($lead), null, $layout)) {
                $sent[] = $to;
            }
        }

        return $sent;
    }

    /** @return string[] Adresele din admin → Setări site → Email → „Notificări cereri noi” (separate prin virgulă). */
    public static function adminRecipients(): array
    {
        $smtp = (array) SiteSetting::getValue('smtp', []);
        $raw = (string) ($smtp['admin_notify_to'] ?? '');
        $list = array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', $raw)), fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)));

        return $list ?: [self::DEFAULT_ADMIN_EMAIL];
    }

    /** @return string[] Telefoanele adminului pentru SMS (Setări site → SMS → „Telefon notificări admin”). */
    public static function adminPhones(): array
    {
        $smso = (array) SiteSetting::getValue('smso', []);

        return array_values(array_filter(array_map('trim', preg_split('/[,;]+/', (string) ($smso['admin_phone'] ?? ''))), fn ($p) => strlen(preg_replace('/\D+/', '', $p)) >= 9));
    }

    public function notifyAdminNewLead(Lead $lead): void
    {
        foreach (self::adminRecipients() as $to) {
            $this->sendEmail('lead.admin_email', $to, $this->vars($lead), $lead->id, $this->adminLayout($lead));
        }
        foreach (self::adminPhones() as $phone) {
            $this->sendSms('lead.admin_sms', $phone, $this->vars($lead), $lead->id);
        }
    }

    /** Cerere atribuită unui atelier: atelierul (SMS + email) și clientul (SMS + email). */
    public function notifyAssigned(Lead $lead, Provider $provider): void
    {
        $this->notifyProviderAssigned($lead, $provider);

        $vars = $this->vars($lead, $provider);
        if ($lead->phone) {
            $this->sendSms('lead.customer_assigned_sms', $lead->phone, $vars, $lead->id);
        }
        if ($lead->email) {
            $this->sendEmail('lead.customer_assigned_email', $lead->email, $vars, $lead->id, [
                'kicker' => 'Atelier găsit',
                'title' => 'Am găsit un atelier partener pentru mașina ta',
                'reference' => $lead->reference,
                'rows' => array_values(array_filter([
                    ['Atelier partener', (string) ($provider->company_name ?? '')],
                    ['Mașina', trim(($lead->vehicle_brand ?? '').' '.($lead->vehicle_model ?? '').' '.($lead->vehicle_year ?? ''))],
                    ['Localitate', (string) optional($lead->city)->name],
                ], fn ($r) => trim($r[1]) !== '')),
                'buttons' => [['Vezi cum funcționează', $this->url('/#cum-functioneaza'), true]],
                'note' => 'Atelierul te contactează în curând cu oferta și propunerea de programare. Nu ai nicio obligație să accepți oferta.',
            ]);
        }
    }

    /** Clientului îi comunicăm doar pașii care îl privesc. */
    public const CUSTOMER_STATUS_MESSAGES = [
        'contactat' => 'Atelierul partener a preluat cererea și te-a contactat (sau te contactează în curând).',
        'programata' => 'Montajul a fost programat. Dacă trebuie să schimbi ora, anunță atelierul cât mai devreme.',
        'finalizata' => 'Lucrarea a fost finalizată. Respectă timpul de uscare a adezivului indicat de tehnician și evită spălătoriile cu jet în primele zile.',
        'anulata' => 'Cererea a fost anulată. Dacă ai în continuare nevoie de un parbriz, poți trimite oricând o cerere nouă.',
    ];

    /**
     * Schimbare de status: clientul (pașii importanți), adminul (orice schimbare făcută de atelier)
     * și atelierul (dacă adminul anulează o cerere atribuită lui).
     */
    public function notifyStatusChanged(Lead $lead, ?string $from, string $to, ?\App\Models\User $by = null): void
    {
        if ($from === $to || $to === 'atribuita') {
            return; // atribuirea are notificările ei
        }
        $vars = $this->vars($lead, $lead->assignedProvider);
        $vars['status'] = \App\Support\LeadStatus::label($to);
        $vars['status_old'] = \App\Support\LeadStatus::label($from);
        $vars['status_message'] = self::CUSTOMER_STATUS_MESSAGES[$to] ?? '';

        // Clientul
        if (isset(self::CUSTOMER_STATUS_MESSAGES[$to])) {
            if ($lead->phone) {
                $this->sendSms('lead.customer_status_sms', $lead->phone, $vars, $lead->id);
            }
            if ($lead->email) {
                $this->sendEmail('lead.customer_status_email', $lead->email, $vars, $lead->id, [
                    'kicker' => 'Actualizare cerere',
                    'title' => 'Cererea ta: '.mb_strtolower($vars['status']),
                    'reference' => $lead->reference,
                    'rows' => $this->leadRows($lead, false),
                    'buttons' => $to === 'anulata'
                        ? [['Trimite o cerere nouă', $this->url('/cerere-oferta'), true]]
                        : [['Ghiduri despre parbriz', $this->url('/blog'), false]],
                    'note' => $vars['status_message'],
                ]);
            }
        }

        // Adminul: schimbările făcute de atelier (din portal)
        $byProvider = (bool) $by?->isProvider();
        if ($byProvider) {
            foreach (self::adminRecipients() as $email) {
                $this->sendEmail('lead.admin_status_email', $email, $vars, $lead->id, [
                    'kicker' => $to === 'refuzata' ? 'Atelierul a refuzat' : 'Status actualizat',
                    'title' => ($vars['provider_name'] ?: 'Atelierul').': '.$vars['status_old'].' → '.$vars['status'],
                    'reference' => $lead->reference,
                    'rows' => $this->leadRows($lead, true),
                    'buttons' => [['Deschide cererea în admin', $this->url('/admin/leads/'.$lead->id.'/edit'), true]],
                    'note' => $to === 'refuzata' ? 'Cererea trebuie atribuită altui atelier partener.' : null,
                ]);
            }
            if ($to === 'refuzata') {
                foreach (self::adminPhones() as $phone) {
                    $this->sendSms('lead.admin_status_sms', $phone, $vars, $lead->id);
                }
            }
        }

        // Atelierul: adminul a anulat cererea atribuită
        if (! $byProvider && $to === 'anulata' && $lead->assignedProvider) {
            $p = $lead->assignedProvider;
            $phone = $p->phone ?: optional($p->user)->phone;
            $email = $p->email ?: optional($p->user)->email;
            if ($phone) {
                $this->sendSms('lead.provider_status_sms', $phone, $vars, $lead->id);
            }
            if ($email) {
                $this->sendEmail('lead.provider_status_email', $email, $vars, $lead->id, [
                    'kicker' => 'Cerere anulată',
                    'title' => 'Cererea '.$lead->reference.' a fost anulată',
                    'reference' => $lead->reference,
                    'rows' => $this->leadRows($lead, false),
                    'buttons' => [['Deschide portalul', $this->url('/portal/leads'), true]],
                    'note' => 'Nu mai este nevoie să contactezi clientul pentru această cerere.',
                ]);
            }
        }
    }

    /**
     * SMS cu linkul privat al cererii (lead.link_sms / lead.link_paid_sms): textul se scurtează,
     * linkul rămâne întreg, fără diacritice (max. 160 caractere).
     */
    public function sendLinkSms(Lead $lead, string $to, string $templateKey, string $link): bool
    {
        $defaults = [
            'lead.link_sms' => 'inlocuireparbriz.ro: cerere noua {category}, {vehicle_brand} {vehicle_model}, {city}. Detalii: {link}',
            'lead.link_paid_sms' => 'inlocuireparbriz.ro: client {customer_name}, tel {phone}. Detalii cerere: {link}',
        ];
        $smso = (array) SiteSetting::getValue('smso', []);
        if (! ($smso['enabled'] ?? false)) {
            $this->log('sms', $templateKey, $to, 'skipped', ['reason' => 'disabled'], $lead->id);

            return false;
        }

        $tpl = NotificationTemplate::query()->where('key', $templateKey)->where('is_active', true)->first();
        $template = $tpl?->body ?: ($defaults[$templateKey] ?? '{link}');
        if (! str_contains($template, '{link}')) {
            $template .= ' {link}';
        }
        $text = \Illuminate\Support\Str::ascii($this->render($template, $this->vars($lead)));
        $text = preg_replace('/\s{2,}/', ' ', $text) ?? $text;
        [$before, $after] = explode('{link}', $text, 2);
        $room = 160 - strlen($link) - strlen($after);
        if (strlen($before) > $room) {
            $before = rtrim(substr($before, 0, max(0, $room - 1))).' ';
        }

        $digits = preg_replace('/\D+/', '', $to) ?? '';
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '4'.$digits;
        }
        $client = new SmsoClient((string) SettingSecret::reveal($smso['api_key'] ?? ''));
        $result = $client->send('+'.$digits, $smso['sender'] ?? '', $before.$link.$after, 'transactional');
        $this->log('sms', $templateKey, $to, $result['ok'] ? 'sent' : 'failed', $result, $lead->id);

        return (bool) $result['ok'];
    }

    public function notifyCustomerReceived(Lead $lead): void
    {
        if ($lead->phone) {
            $this->sendSms('lead.customer_sms', $lead->phone, $this->vars($lead), $lead->id);
        }

        if ($lead->email) {
            $this->sendEmail('lead.customer_email', $lead->email, $this->vars($lead), $lead->id, $this->customerLayout($lead));
        }
    }

    /** @param  array<string,string>  $vars */
    protected function sendSms(string $templateKey, string $to, array $vars, ?int $leadId): void
    {
        $smso = (array) SiteSetting::getValue('smso', []);
        if (! ($smso['enabled'] ?? false)) {
            $this->log('sms', $templateKey, $to, 'skipped', ['reason' => 'disabled'], $leadId);

            return;
        }

        $tpl = NotificationTemplate::query()->where('key', $templateKey)->where('is_active', true)->first();
        $body = $this->render($tpl?->body ?? 'Cerere {reference} — inlocuireparbriz.ro', $vars);

        $client = new SmsoClient((string) SettingSecret::reveal($smso['api_key'] ?? ''));
        $sender = $smso['sender'] ?? '';
        $result = $client->send($to, $sender, $body, 'transactional');

        $this->log(
            'sms',
            $templateKey,
            $to,
            $result['ok'] ? 'sent' : 'failed',
            $result,
            $leadId
        );
    }

    /** @param  array<string,string>  $vars */
    protected function sendEmail(string $templateKey, string $to, array $vars, ?int $leadId, array $layout = []): bool
    {
        $smtp = (array) SiteSetting::getValue('smtp', []);
        if (! ($smtp['enabled'] ?? false)) {
            $this->log('email', $templateKey, $to, 'skipped', ['reason' => 'disabled'], $leadId);
            $this->lastError = 'Trimiterea de email este dezactivată (Setări site → Email).';

            return false;
        }

        $tpl = NotificationTemplate::query()->where('key', $templateKey)->where('is_active', true)->first();
        $subject = $this->render($tpl?->subject ?? ($layout['title'] ?? 'Notificare').' – {reference}', $vars);
        $body = $this->render($tpl?->body ?? '', $vars);
        $html = view('emails.notification', array_merge([
            'title' => $subject,
            'preheader' => $subject,
            'intro' => $body,
            'rows' => [],
            'buttons' => [],
            'note' => null,
            'reference' => $vars['reference'] ?? null,
        ], $layout, ['intro' => $body]))->render();
        $text = trim($body."\n\n".collect($layout['rows'] ?? [])->map(fn ($r) => $r[0].': '.$r[1])->implode("\n")
            ."\n\n".collect($layout['buttons'] ?? [])->map(fn ($b) => $b[0].': '.$b[1])->implode("\n"));

        try {
            // Folosim serverul SMTP configurat în admin (Setări site), nu cel din .env.
            config(['mail.mailers.site_smtp' => [
                'transport' => 'smtp',
                'host' => $smtp['host'] ?? null,
                'port' => (int) ($smtp['port'] ?? 465),
                'username' => $smtp['username'] ?? null,
                'password' => SettingSecret::reveal($smtp['password'] ?? null),
                'scheme' => ($smtp['encryption'] ?? '') === 'ssl' ? 'smtps' : null,
                'timeout' => 20,
            ]]);
            $mailer = filled($smtp['host'] ?? null) ? Mail::mailer('site_smtp') : Mail::mailer();

            $mailer->html($html, function ($message) use ($to, $subject, $smtp, $text) {
                $message->to($to)->subject($subject);
                $message->getSymfonyMessage()->text($text);
                if (! empty($smtp['from_address'])) {
                    $message->from($smtp['from_address'], $smtp['from_name'] ?? 'inlocuireparbriz.ro');
                }
            });
            $this->log('email', $templateKey, $to, 'sent', [], $leadId);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Email send failed', ['error' => $e->getMessage()]);
            $this->log('email', $templateKey, $to, 'failed', ['error' => $e->getMessage()], $leadId);
            $this->lastError = $e->getMessage();

            return false;
        }
    }

    /** @return array<string,mixed> */
    protected function adminLayout(Lead $lead): array
    {
        return [
            'kicker' => $lead->urgency ? 'Cerere nouă · urgentă' : 'Cerere nouă',
            'title' => 'Cerere nouă de la '.($lead->customer_name ?: 'un client'),
            'reference' => $lead->reference,
            'rows' => $this->leadRows($lead, true),
            'buttons' => array_values(array_filter([
                ['Deschide cererea în admin', $this->url('/admin/leads/'.$lead->id.'/edit'), true],
                $this->telButton($lead->phone, 'Sună clientul'),
                $this->whatsappButton($lead->phone),
                $lead->email ? ['Scrie clientului', 'mailto:'.$lead->email.'?subject='.rawurlencode('Cererea '.$lead->reference.' – '.$this->brand()), false] : null,
            ])),
            'note' => 'Primită '.optional($lead->created_at)->timezone('Europe/Bucharest')?->format('d.m.Y, H:i').($lead->landing_path ? ' · din pagina '.$lead->landing_path : ''),
        ];
    }

    /** @return array<string,mixed> */
    protected function providerLayout(Lead $lead): array
    {
        return [
            'kicker' => 'Cerere alocată',
            'title' => 'Ai o cerere nouă de la '.$this->brand(),
            'reference' => $lead->reference,
            'rows' => $this->leadRows($lead, true),
            'buttons' => array_values(array_filter([
                ['Vezi cererea în portal', $this->url('/portal/leads/'.$lead->id), true],
                $this->telButton($lead->phone, 'Sună clientul'),
            ])),
            'note' => 'Te rugăm să confirmi în portal dacă preiei lucrarea și să contactezi clientul cât mai curând.',
        ];
    }

    /** @return array<string,mixed> */
    protected function customerLayout(Lead $lead): array
    {
        $phone = \App\Support\Company::display()['phone'] ?? '';

        return [
            'kicker' => 'Cerere primită',
            'title' => 'Mulțumim, '.(trim(strtok((string) $lead->customer_name, ' ')) ?: 'am primit cererea').'!',
            'reference' => $lead->reference,
            'rows' => $this->leadRows($lead, false),
            'buttons' => array_values(array_filter([
                ['Vezi cum funcționează', $this->url('/#cum-functioneaza'), true],
                $phone ? $this->telButton($phone, 'Sună-ne') : null,
                ['Ghiduri despre parbriz', $this->url('/blog'), false],
            ])),
            'note' => 'Ce urmează: verificăm sticla potrivită mașinii tale și îți confirmăm disponibilitatea unui atelier partener din zona ta, apoi primești oferta. Nu ai nicio obligație să o accepți.',
        ];
    }

    protected function sampleLead(): Lead
    {
        $lead = new Lead([
            'reference' => 'IP-'.now()->format('ymd').'-0042',
            'customer_name' => 'Ion Popescu',
            'phone' => '0722 000 000',
            'email' => 'client@example.com',
            'vehicle_brand' => 'Dacia', 'vehicle_model' => 'Duster', 'vehicle_year' => '2021',
            'glass_type' => 'parbriz', 'glass_features' => ['senzor_ploaie', 'camera_adas'],
            'address_text' => 'Str. Exemplu 1, Brașov', 'service_location_type' => 'domiciliu',
            'description' => 'Fisură de aproximativ 20 cm, pornită de la o ciobitură.',
            'urgency' => true,
        ]);
        $lead->id = 42;
        $lead->created_at = now();

        return $lead;
    }

    /** HTML-ul complet al emailului, cu date de exemplu — pentru previzualizarea din admin. */
    public function previewHtml(string $key, ?string $subject, ?string $body): string
    {
        $lead = $this->sampleLead();
        $vars = $this->vars($lead);
        $vars['provider_name'] = 'Atelier Exemplu';
        $vars['status'] = 'Programată';
        $vars['status_old'] = 'Atribuită';
        $vars['status_message'] = self::CUSTOMER_STATUS_MESSAGES['programata'];
        $layout = match ($key) {
            'lead.admin_email' => $this->adminLayout($lead),
            'lead.provider_email' => $this->providerLayout($lead),
            'lead.customer_email' => $this->customerLayout($lead),
            'lead.customer_assigned_email' => ['kicker' => 'Atelier găsit', 'title' => 'Am găsit un atelier partener pentru mașina ta', 'rows' => [['Atelier partener', 'Atelier Exemplu'], ['Mașina', 'Dacia Duster 2021']], 'buttons' => [['Vezi cum funcționează', $this->url('/#cum-functioneaza'), true]], 'note' => 'Atelierul te contactează în curând cu oferta și propunerea de programare.'],
            'lead.customer_status_email' => ['kicker' => 'Actualizare cerere', 'title' => 'Cererea ta: programată', 'rows' => $this->leadRows($lead, false), 'buttons' => [['Ghiduri despre parbriz', $this->url('/blog'), false]], 'note' => self::CUSTOMER_STATUS_MESSAGES['programata']],
            'lead.admin_status_email' => ['kicker' => 'Status actualizat', 'title' => 'Atelier Exemplu: Atribuită → Programată', 'rows' => $this->leadRows($lead, true), 'buttons' => [['Deschide cererea în admin', $this->url('/admin/leads/42/edit'), true]]],
            'lead.provider_status_email' => ['kicker' => 'Cerere anulată', 'title' => 'Cererea a fost anulată', 'rows' => $this->leadRows($lead, false), 'buttons' => [['Deschide portalul', $this->url('/portal/leads'), true]], 'note' => 'Nu mai este nevoie să contactezi clientul pentru această cerere.'],
            default => ['title' => 'Notificare', 'rows' => $this->leadRows($lead, true), 'buttons' => []],
        };

        return view('emails.notification', array_merge(['preheader' => '', 'note' => null, 'reference' => $lead->reference], $layout, [
            'intro' => $this->render((string) $body, $vars),
            'preheader' => $this->render((string) $subject, $vars),
        ]))->render();
    }

    protected function brand(): string
    {
        return (string) (\App\Support\Company::display()['brand'] ?? 'inlocuireparbriz.ro');
    }

    protected function url(string $path): string
    {
        return rtrim((string) config('inlocuireparbriz.canonical_url', config('app.url')), '/').'/'.ltrim($path, '/');
    }

    protected function telButton(?string $phone, string $label): ?array
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '40'.substr($digits, 1);
        }

        return [$label, 'tel:+'.$digits, false];
    }

    protected function whatsappButton(?string $phone): ?array
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '40'.substr($digits, 1);
        }

        return ['WhatsApp', 'https://wa.me/'.$digits, false];
    }

    /** @return array<int,array{0:string,1:string}> Detaliile cererii, doar câmpurile completate. */
    protected function leadRows(Lead $lead, bool $withContact): array
    {
        $glassTypes = (array) config('inlocuireparbriz.glass_types', []);
        $features = (array) config('inlocuireparbriz.glass_features', []);
        $locations = (array) config('inlocuireparbriz.location_types', []);
        $label = fn ($map, $key) => is_array($map[$key] ?? null) ? ($map[$key]['label'] ?? $key) : ($map[$key] ?? $key);

        $rows = [];
        if ($withContact) {
            $rows[] = ['Client', (string) $lead->customer_name];
            $rows[] = ['Telefon', (string) $lead->phone];
            $rows[] = ['Email', (string) ($lead->email ?? '')];
        }
        $rows[] = ['Serviciu', (string) optional($lead->category)->name];
        $rows[] = ['Mașina', trim(($lead->vehicle_brand ?? '').' '.($lead->vehicle_model ?? '').' '.($lead->vehicle_year ?? ''))];
        $rows[] = ['Serie șasiu (VIN)', (string) ($lead->vehicle_vin ?? '')];
        $rows[] = ['Geam', $lead->glass_type ? (string) $label($glassTypes, $lead->glass_type) : ''];
        $rows[] = ['Dotări', implode(', ', array_map(fn ($f) => $f === 'nu_stiu' ? 'nu știe' : (string) $label($features, $f), (array) $lead->glass_features))];
        $rows[] = ['Localitate', trim(implode(', ', array_filter([optional($lead->city)->name, optional($lead->sector)->name])))];
        $rows[] = ['Adresă', (string) ($lead->address_text ?? '')];
        $rows[] = ['Loc montaj', $lead->service_location_type ? (string) $label($locations, $lead->service_location_type) : ''];
        $rows[] = ['Dată preferată', trim(optional($lead->preferred_date)->format('d.m.Y').' '.($lead->preferred_time ?? ''))];
        $rows[] = ['CASCO', $lead->insurance_casco ? 'da' : ''];
        $rows[] = ['Urgent', $lead->urgency ? 'da' : ''];
        $rows[] = ['Mesaj', (string) ($lead->description ?? '')];

        return array_values(array_filter($rows, fn ($r) => trim($r[1]) !== ''));
    }

    /** @param  array<string,string>  $vars */
    protected function render(string $template, array $vars): string
    {
        $out = $template;
        foreach ($vars as $key => $value) {
            $out = str_replace('{'.$key.'}', (string) $value, $out);
        }

        return $out;
    }

    /** @return array<string,string> */
    protected function vars(Lead $lead, ?Provider $provider = null): array
    {
        return [
            'reference' => (string) $lead->reference,
            'request_id' => (string) $lead->reference,
            'customer_name' => (string) $lead->customer_name,
            'customer_phone' => (string) $lead->phone,
            'customer_email' => (string) ($lead->email ?? ''),
            'vehicle_brand' => (string) ($lead->vehicle_brand ?? ''),
            'vehicle_model' => (string) ($lead->vehicle_model ?? ''),
            'vehicle_year' => (string) ($lead->vehicle_year ?? ''),
            'vehicle_vin' => (string) ($lead->vehicle_vin ?? ''),
            'glass_type' => (string) ($lead->glass_type ?? ''),
            'glass_features' => is_array($lead->glass_features ?? null) ? implode(', ', $lead->glass_features) : '',
            'service_type' => (string) optional($lead->category)->name,
            'city' => (string) optional($lead->city)->name,
            'sector' => (string) optional($lead->sector)->name,
            'address' => (string) ($lead->address_text ?? ''),
            'description' => (string) ($lead->description ?? ''),
            'preferred_date' => (string) ($lead->preferred_date ?? ''),
            'preferred_time' => (string) ($lead->preferred_time ?? ''),
            'urgency' => $lead->urgency ? 'urgent' : 'normal',
            'provider_name' => (string) ($provider?->company_name ?? $provider?->name ?? ''),
            'category' => (string) optional($lead->category)->name,
            'phone' => (string) $lead->phone,
        ];
    }

    /** @param  array<string,mixed>  $payload */
    protected function log(string $channel, string $templateKey, string $to, string $status, array $payload, ?int $leadId): void
    {
        try {
            NotificationLog::query()->create([
                'channel' => $channel,
                'template_key' => $templateKey,
                'recipient' => $to,
                'status' => $status,
                'payload' => array_merge($payload, ['lead_id' => $leadId]),
                'sent_at' => $status === 'sent' ? now() : null,
                'error' => is_string($payload['error'] ?? null) ? $payload['error'] : null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('notification_log_failed', ['error' => $e->getMessage()]);
        }
    }
}

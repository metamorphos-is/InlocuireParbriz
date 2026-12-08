<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<title>Cerere {{ $lead->reference }} — {{ $brand }}</title>
<style>
*{box-sizing:border-box}body{margin:0;font:16px/1.5 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#f3f5f8;color:#1c2430}
.w{max-width:560px;margin:0 auto;padding:16px}.card{background:#fff;border-radius:14px;padding:18px;margin-bottom:14px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
h1{font-size:20px;margin:0 0 4px}.muted{color:#6b7585;font-size:14px}.row{display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid #eef0f3}.row:last-child{border:0}
.row b{font-weight:600;text-align:right}.badge{display:inline-block;padding:2px 10px;border-radius:99px;font-size:13px;font-weight:600}
.ok{background:#e3f7ea;color:#16794a}.no{background:#fdecec;color:#b42318}.urg{background:#fff1db;color:#a15c00}
.lock{filter:blur(5px);user-select:none}.btn{display:block;width:100%;border:0;border-radius:10px;padding:14px;font-size:17px;font-weight:700;background:#1f6feb;color:#fff;cursor:pointer;text-align:center;text-decoration:none}
.btn.alt{background:#16794a}.link{background:none;border:0;color:#1f6feb;text-decoration:underline;font-size:15px;cursor:pointer;padding:8px 0;display:block;margin:6px auto 0}
dialog{border:0;border-radius:14px;max-width:420px;padding:20px}dialog::backdrop{background:rgba(0,0,0,.45)}.err{background:#fdecec;color:#b42318;padding:10px;border-radius:8px;margin-bottom:10px}
p.desc{white-space:pre-line;margin:6px 0 0}
</style>
</head>
<body>
<div class="w">
  <div class="card">
    <h1>{{ $lead->category?->name ?? 'Cerere de ofertă' }}</h1>
    <div class="muted">Cerere {{ $lead->reference }} · primită {{ $lead->created_at?->format('d.m.Y H:i') }}</div>
    <div style="margin-top:12px">
      <div class="row"><span>Localitate</span><b>{{ $lead->city?->name ?? '—' }}{{ $lead->sector ? ', '.$lead->sector->name : '' }}</b></div>
      @if($lead->urgency)<div class="row"><span>Urgență</span><b><span class="badge urg">Urgent</span></b></div>@endif
      @foreach($details as $label => $value)<div class="row"><span>{{ $label }}</span><b>{{ $value }}</b></div>@endforeach
      <div class="row"><span>Status</span><b>@if($lead->isPaid())<span class="badge no">Preluată</span>@else<span class="badge ok">Disponibilă</span>@endif</b></div>
    </div>
    @if($description !== '')
      <div style="margin-top:10px"><b>Descriere</b><p class="desc">{{ $description }}</p></div>
    @endif
  </div>

  @if($isOwner)
    <div class="card">
      <h1>Datele clientului</h1>
      <div class="row"><span>Nume</span><b>{{ $lead->customer_name }}</b></div>
      <div class="row"><span>Telefon</span><b><a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></b></div>
      @if($lead->email)<div class="row"><span>Email</span><b><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></b></div>@endif
      @if($lead->address_text)<div class="row"><span>Adresă</span><b>{{ $lead->address_text }}</b></div>@endif
      <a class="btn alt" style="margin-top:12px" href="tel:{{ $lead->phone }}">Sună clientul</a>
      <p class="muted" style="margin:10px 0 0">Păstrează acest link: îl poți redeschide oricând. Ți l-am trimis și prin SMS.</p>
    </div>
  @elseif($taken)
    <div class="card"><h1>Cerere preluată</h1><p class="muted" style="margin:0">Această cerere a fost deja preluată de alt specialist și nu mai este disponibilă.</p></div>
  @else
    <div class="card">
      @if($error)<div class="err">{{ $error }}</div>@endif
      <div class="row"><span>Nume client</span><b class="lock">Ion Popescu</b></div>
      <div class="row"><span>Telefon</span><b class="lock">07xx xxx xxx</b></div>
      <div class="row" style="margin-bottom:12px"><span>Adresă</span><b class="lock">Strada Exemplu 10</b></div>
      @if($payReady)
        <form method="post" action="{{ url('/c/'.$lead->unlock_token.'/plata') }}">@csrf
          <button class="btn" type="submit">Vezi datele clientului · {{ rtrim(rtrim(number_format($price, 2, ',', '.'), '0'), ',') }} lei</button>
        </form>
      @else
        <div class="err">Plata online va fi disponibilă în curând.</div>
      @endif
      <button class="link" type="button" onclick="document.getElementById('how').showModal()">Cum funcționează?</button>
    </div>
  @endif
</div>

<dialog id="how">
  <h1 style="font-size:18px">Cum funcționează</h1>
  <p>Vezi gratuit detaliile cererii. Datele de contact ale clientului sunt ascunse.</p>
  <p>După ce achiți <b>{{ rtrim(rtrim(number_format($price, 2, ',', '.'), '0'), ',') }} lei</b> cu cardul, vezi imediat numele, telefonul și adresa clientului și îl poți contacta direct.</p>
  <p>Cererea devine <b>exclusiv a ta</b>: nimeni altcineva nu o mai poate prelua. Primești și un SMS cu linkul către datele clientului.</p>
  <p class="muted">Nu ai nevoie de cont. Plata e procesată securizat prin Stripe.</p>
  <button class="btn" type="button" onclick="this.closest('dialog').close()">Am înțeles</button>
</dialog>
</body>
</html>

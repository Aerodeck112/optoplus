@php($tr = app(\App\Modules\I18n\Services\HtmlTranslator::class))
@php($t = fn (string $s) => $locale === 'ro' ? $s : $tr->plain($s, $locale))
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>{{ $order ? 'Fișă recenzie — '.$order->number : 'Fișă recenzie — Optoplus' }}</title>
{{-- 1.0.28: fișa pentru colet (A6), cu codul QR al paginii de recenzie. Se tipărește din browser (Ctrl+P). --}}
<style>
    @page { size: A6 portrait; margin: 0; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Hanken Grotesk", system-ui, sans-serif; color: #053b5e; background: #eef2f6; }
    .bar { display: flex; gap: 12px; justify-content: center; align-items: center; padding: 14px; font-size: 14px; }
    .bar button, .bar a { font: inherit; padding: 8px 16px; border-radius: 999px; border: 1px solid #053b5e; background: #053b5e; color: #fff; cursor: pointer; text-decoration: none; }
    .bar a { background: #fff; color: #053b5e; }
    .card { width: 105mm; height: 148mm; margin: 0 auto 24px; background: #fff; padding: 10mm 9mm; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 24px rgba(5, 59, 94, .12); }
    .card img.logo { height: 13mm; margin-bottom: 5mm; }
    h1 { font-size: 17pt; line-height: 1.15; margin: 0 0 3mm; }
    p { margin: 0 0 3mm; font-size: 10.5pt; line-height: 1.35; color: #2c3e50; }
    .qr { width: 52mm; height: 52mm; margin: 2mm 0 3mm; }
    .qr svg { width: 100%; height: 100%; }
    .stars { color: #e8a33d; font-size: 16pt; letter-spacing: 2px; margin-bottom: 2mm; }
    .url { font-size: 8pt; color: #5b6b7b; word-break: break-all; }
    .order { margin-top: auto; font-size: 8pt; color: #5b6b7b; }
    @media print { body { background: #fff; } .bar { display: none; } .card { margin: 0; box-shadow: none; } }
</style>
</head>
<body>
<div class="bar"><button type="button" data-print>Tipărește</button><a href="{{ url()->previous() }}">Înapoi</a><span>Fișa are mărimea A6 (un sfert de A4).</span></div>
<div class="card">
    <img class="logo" src="/images/optoplus-logo.png" alt="Optoplus">
    <h1>{{ $order ? $t('Mulțumim pentru comandă!') : $t('Vă mulțumim!') }}</h1>
    <p>{{ $t('Cum vi se par ochelarii? Scanați codul cu telefonul și spuneți-ne părerea — durează un minut.') }}</p>
    <div class="stars" aria-hidden="true">★★★★★</div>
    <div class="qr">{!! $qr !!}</div>
    <p>{{ $t('Recenzia dumneavoastră îi ajută pe alți clienți să aleagă.') }}</p>
    <div class="url">{{ $url }}</div>
    @if ($order)<div class="order">{{ $t('Comanda') }} {{ $order->number }}</div>@endif
</div>
<script nonce="{{ app('csp-nonce') }}">document.querySelector('[data-print]').addEventListener('click', () => window.print());</script>
</body>
</html>

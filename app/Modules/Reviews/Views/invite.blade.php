@extends('layouts.site')
@section('title', 'Lăsați-ne o recenzie')
@section('robots', 'noindex, nofollow')
@section('content')
{{-- 1.0.28: pagina deschisă din codul QR de pe fișa din colet (sau din email): ramele din comandă + părerea despre magazin. --}}
<div class="wrap page-pad invite">
    <header class="invite__head">
        @if ($firstName)<p class="invite__hello">Bună, <span translate="no">{{ $firstName }}</span>!</p>@endif
        <h1>Cum vi se par ochelarii?</h1>
        <p class="lead">@if ($order)Mulțumim pentru comandă! @endif Părerea dumneavoastră îi ajută pe alți clienți să aleagă și pe noi să lucrăm mai bine. Durează un minut.</p>
        @if ($order)<p class="small muted">Comanda <span translate="no">{{ $order->number }}</span></p>@endif
    </header>
    @if (session('review_sent'))<div class="notice notice--ok" role="status"><x-site.icon name="check" /><p>Mulțumim! Recenzia apare pe site după ce o verificăm.</p></div>@endif
    @if ($errors->any())<div class="notice notice--error" role="alert"><x-site.icon name="warn" /><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

    @foreach ($products as $i => $p)
        @php($img = $p->images->first(fn ($x) => $x->media)?->media)
        <section class="invite__item box" id="produs-{{ $p->id }}" aria-labelledby="pt-{{ $p->id }}">
            <div class="invite__product">
                @if ($img)<img src="{{ $img->bestUrl(320) }}" alt="" width="120" height="90" loading="lazy">@endif
                <div><h2 id="pt-{{ $p->id }}" class="h-reset">{{ $p->name }}</h2>@if ($p->brand)<span class="small muted">{{ $p->brand->name }}</span>@endif</div>
            </div>
            @if (in_array($p->id, $done, true))
                <p class="invite__done"><x-site.icon name="check" />Ați lăsat deja o recenzie pentru această ramă. Mulțumim!</p>
            @else
                @include('reviews::partials.form', ['rp' => $p, 'fid' => 'p'.$p->id, 'code' => $code, 'prefillName' => $firstName])
            @endif
        </section>
    @endforeach

    <section class="invite__item box" id="magazin" aria-labelledby="pt-magazin">
        <h2 id="pt-magazin" class="h-reset">{{ $products->isNotEmpty() ? 'Și despre Optoplus, în general?' : 'Cum a fost experiența cu Optoplus?' }}</h2>
        <p class="small muted">Comanda, livrarea, comunicarea cu noi.</p>
        @if ($shopDone)
            <p class="invite__done"><x-site.icon name="check" />Ne-ați spus deja părerea. Mulțumim!</p>
        @else
            @include('reviews::partials.form', ['rp' => null, 'fid' => 'shop', 'code' => $code, 'prefillName' => $firstName])
        @endif
    </section>
    <p class="reviews__policy small muted"><strong>Cum verificăm recenziile:</strong> le citim înainte de publicare și nu publicăm spam, limbaj jignitor sau date personale; nu ștergem recenziile pentru că sunt negative. Cele marcate „Cumpărare verificată” sunt trimise de pe adresa de email a unei comenzi la noi; celelalte nu sunt verificate ca provenind de la cumpărători.</p>
    @if ($order)<p class="small muted">Recenziile lăsate de pe această pagină primesc eticheta „Cumpărare verificată”. Pe site apare doar prenumele și inițiala numelui.</p>@endif
</div>
@endsection

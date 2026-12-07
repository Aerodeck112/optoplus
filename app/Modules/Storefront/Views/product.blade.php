@extends('layouts.site')
@section('title', $product->seo_title ?: $product->name)
@section('description', $product->seo_description ?: \App\Core\Support\Html::plain($product->short_description ?: ($product->brand?->name.' — ramă de ochelari de vedere'.($spec?->sizeNotation() ? ', mărime '.$spec->sizeNotation() : '').'. Comand-o simplă sau cu lentile produse în laboratorul Optoplus.'), 155))
@section('og_type', 'product')
@if ($img = $product->imageFor($default['model']->id ?? null)?->media)@section('og_image', url($img->bestUrl(1200)))@endif
@if ($product->noindex)@section('robots', 'noindex, follow')@endif
@section('content')
@php($price = $default['price'] ?? null)
@if (! empty($staffEdit))
    {{-- 1.0.21: doar pentru colegii autentificați în panou; pagina nu intră în cache. --}}
    <div class="staff-bar" role="region" aria-label="Instrumente pentru echipă" data-no-localize translate="no" lang="ro">
        @if ($product->status !== 'published')<span class="staff-bar__state">{{ $product->status === 'draft' ? 'Ciornă — clienții nu o văd' : 'Retras — clienții nu îl văd' }}</span>@endif
        <a class="staff-bar__btn" href="{{ $staffEdit }}" data-no-localize>✎ Editează produsul</a>
    </div>
@endif
<div class="wrap">
    <x-site.breadcrumbs :items="array_filter(['Ochelari și rame' => '/rame/', $product->brand?->name => $product->brand?->url(), $product->name => null])" />
    <div class="product">
        <div class="product__media">
            {{-- 1.0.23: la alegerea culorii se văd pozele ei (variantă); o culoare fără poze proprii arată pozele comune. --}}
            @php($defaultId = $default['model']->id ?? null)
            @php($gallery = $product->galleryFor($defaultId)->filter(fn ($i) => $i->media)->values())
            @php($byColor = $variants->count() > 1 && $gallery->contains(fn ($i) => $i->variant_id !== null))
            <div class="gallery" data-module="gallery" @if($byColor) data-by-color data-default-variant="{{ $defaultId }}" @endif>
                @php($first = $gallery->first())
                <div class="gallery__main" data-gallery-main @if($first?->media) data-zoom="{{ $first->media->zoomUrl() }}" data-zoom-w="{{ $first->media->width }}" @endif>
                    <x-site.picture :media="$first?->media" :alt="$product->name" :eager="true" sizes="(min-width: 1000px) 640px, 100vw" />
                    @if ($first?->media)
                        <button type="button" class="gallery__full" data-gallery-full aria-label="Mărește pe tot ecranul" title="Mărește pe tot ecranul"><x-site.icon name="search" /></button>
                    @endif
                </div>
                @if ($first?->media)
                    {{-- 1.0.25: poza la rezoluție mare, pe tot ecranul; un clic o arată la mărime reală (se derulează) --}}
                    <dialog class="lightbox" data-gallery-lightbox aria-label="Imaginea mărită">
                        <div class="lightbox__frame" data-lightbox-frame><img alt="" data-lightbox-img></div>
                        <p class="lightbox__hint small">Atingeți imaginea pentru mărime reală · Esc pentru închidere</p>
                        <form method="dialog"><button class="lightbox__close" aria-label="Închide">✕</button></form>
                    </dialog>
                @endif
                @if ($gallery->count() > 1)
                    <div class="gallery__thumbs" role="list" aria-label="Alte imagini">
                        @foreach ($gallery as $i => $image)
                            <button type="button" role="listitem" data-gallery-thumb data-variant="{{ $image->variant_id }}" data-zoom="{{ $image->media->zoomUrl() }}" data-zoom-w="{{ $image->media->width }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                    data-src="{{ $image->media->bestUrl(960) }}" data-srcset="{{ $image->media->srcset() }}" data-alt="{{ $product->name }} — imaginea {{ $i + 1 }}">
                                <img src="{{ $image->media->bestUrl(320) }}" alt="" width="76" height="64" loading="lazy">
                                <span class="sr-only">Arată imaginea {{ $i + 1 }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
                <p class="small muted" style="margin-top: 8px">Atingeți imaginea pentru a o mări.</p>
            </div>

        </div>

        <div class="buy">
            @if ($product->brand)<p class="buy__brand"><a class="buy__brand-chip" href="{{ $product->brand->url() }}">{{ $product->brand->name }}</a>@if($product->brand->is_own_brand)<span class="buy__own">marcă proprie</span>@endif</p>@endif
            <h1>{{ $product->name }}</h1>
            <div class="buy__price">
                @if ($price !== null)
                    @if (! empty($reduced))<del class="price-was"><x-site.price :amount="$reduced['was']" /></del>@endif
                    <x-site.price :amount="$price" />@if (! empty($reduced))<span class="sale-badge">−{{ $reduced['percent'] }}%</span>@endif<small>prețul ramei, fără lentile</small>
                    @if (! empty($reduced))<span class="price-note small muted">Prețul tăiat este cel mai mic preț din ultimele 30 de zile înainte de reducere.</span>@endif
                @endif
            </div>
            @if ($withLenses)
                <p class="split-note"><x-site.icon name="lens" /><span>Cu lentile: de la <strong>{{ \App\Core\Support\Money::format($withLenses, true, app(\App\Modules\Regions\Services\Regions::class)->currency()) }}</strong> (rama + o pereche de lentile monofocale{{ ! empty($withLensesFromStock) ? ' din stocul existent' : '' }}). Prețul final îl vedeți la fiecare pas al configurării.</span></p>
            @endif
            <div class="buy__box">
                <form method="post" action="/configurator/start/" class="form" id="buy-form">
                    @if ($variants->count() > 1)
                        <fieldset class="variants">
                            <legend>Culoare</legend>
                            @foreach ($variants as $v)
                                @php($swatch = $byColor ? $product->imageFor($v['model']->id)?->media : null)
                                <label @if($swatch) class="variants__photo" @endif><input type="radio" name="varianta" value="{{ $v['model']->id }}" @checked($loop->first) required>@if($swatch)<img src="{{ $swatch->bestUrl(320) }}" alt="" width="44" height="30" loading="lazy">@endif<x-site.color-dot :hex="$v['model']->color_hex" />{{ $v['model']->name ?: $v['model']->sku }} · <x-site.price :amount="$v['price']" /></label>
                            @endforeach
                        </fieldset>
                    @else
                        <input type="hidden" name="varianta" value="{{ $default['model']->id ?? '' }}">
                        {{-- 1.0.25: rama cu o singură culoare își arată culoarea (numele și mostra), ca în poză să nu fie ghicită --}}
                        @if ($default && ($default['model']->name || $default['model']->color_hex))
                            <p class="variant-one"><span class="variant-one__label">Culoare</span><x-site.color-dot :hex="$default['model']->color_hex" /><strong>{{ $default['model']->name }}</strong></p>
                        @endif
                    @endif
                    <input type="hidden" name="intrare" value="cu_rama">
                    @if ($product->configurable_with_lenses)
                        <button class="btn btn--primary btn--block" type="submit"><x-site.icon name="lens" />Alege lentilele pentru această ramă</button>
                    @endif
                    <button class="btn btn--block" type="submit" formaction="/cos/adauga/"><x-site.icon name="bag" />Adaugă în coș doar rama</button>
                    @csrf
                </form>
                <dl class="facts">
                    <dt>Disponibilitate</dt><dd>{{ $product->availabilityLabel() }}@if($product->lead_time_days_max) · pregătire {{ $product->lead_time_days_min }}–{{ $product->lead_time_days_max }} zile lucrătoare @endif</dd>
                    @if ($default && $variants->count() === 1 && $default['model']->name)<dt>Culoare</dt><dd>{{ $default['model']->name }}</dd>@endif
                    @if ($default)<dt>Cod produs</dt><dd>{{ $default['model']->sku_generated ? '—' : $default['model']->sku }}</dd>@endif
                    @foreach ($attrs as $a)<dt>{{ $a['label'] }}</dt><dd>{{ implode(', ', $a['values']) }}</dd>@endforeach
                    @if ($spec?->sizeNotation())<dt>Mărime</dt><dd>{{ $spec->sizeNotation() }}@if($spec->size_label) ({{ $spec->size_label }})@endif</dd>@endif
                                    @if ($product->brand?->manufacturer_name)
                        {{-- 1.0.22: GPSR (Regulamentul (UE) 2023/988, art. 19) — producătorul și, după caz, persoana responsabilă din UE --}}
                        <dt>Producător</dt><dd translate="no">{{ $product->brand->manufacturer_name }}@if($product->brand->manufacturer_address), {{ $product->brand->manufacturer_address }}@endif @if($product->brand->manufacturer_contact)· {{ $product->brand->manufacturer_contact }}@endif</dd>
                        @if ($product->brand->eu_responsible)<dt>Persoana responsabilă în UE</dt><dd translate="no">{{ $product->brand->eu_responsible }}</dd>@endif
                    @endif
                    <dt>Garanție</dt><dd>garanția legală de conformitate, cel puțin 2 ani · <a href="/garantie-legala/">detalii</a></dd>
                </dl>
                <p class="small muted" style="margin: 0"><x-site.icon name="truck" :size="18" /> Livrarea și costul ei se văd în coș, înainte de plată. Timpul de producție al lentilelor se adaugă celui de transport.</p>
            </div>
            <ul class="perks" aria-label="Pe scurt">
                @if ($product->configurable_with_lenses)
                    <li class="perks__item perks__item--verde"><span class="perks__icon"><x-site.icon name="lab" /></span>Lentile speciale produse în laboratorul nostru</li>
                    <li class="perks__item perks__item--mov"><span class="perks__icon"><x-site.icon name="shield" /></span>Rețeta verificată de un specialist optic</li>
                @endif
                <li class="perks__item perks__item--portocaliu"><span class="perks__icon"><x-site.icon name="truck" /></span>Livrare prin curier în toată România</li>
            </ul>
        </div>
        <div class="product__info">
            @if ($spec && $spec->lens_width_mm)
                <section class="frame-dims" aria-labelledby="dimensiuni">
                    <h2 id="dimensiuni" style="font-size: 1.4rem">Dimensiunile ramei</h2>
                    @include('storefront::partials.frame-dims', ['spec' => $spec])
                    <p class="small muted">Comparați cu cifrele gravate pe brațul ochelarilor pe care îi purtați (ex. {{ $spec->sizeNotation() }}). O diferență de 1–2 mm la lățime este de obicei confortabilă.</p>
                </section>
            @endif
            @if ($product->short_description || $product->description)
                <section class="prose" aria-labelledby="descriere">
                    <h2 id="descriere" style="font-size: 1.4rem">Despre ramă</h2>
                    {!! $product->short_description !!}
                    {!! $product->description !!}
                </section>
            @endif
            @if ($faqs->isNotEmpty())
                <section class="faq" aria-labelledby="intrebari">
                    <h2 id="intrebari" style="font-size: 1.4rem">Întrebări utile</h2>
                    @foreach ($faqs as $faq)<details><summary>{{ $faq->question }}<x-site.icon name="chevron-down" /></summary><div>{!! $faq->answer !!}</div></details>@endforeach
                </section>
            @endif
        </div>
    </div>
    @if ($similar->isNotEmpty())
        <section class="section" style="padding-top: 0" aria-labelledby="similare">
            <div class="section-head"><h2 id="similare">Alte rame {{ $product->brand?->name }}</h2>@if($product->brand)<a class="btn" href="{{ $product->brand->url() }}">Toate ramele {{ $product->brand->name }}</a>@endif</div>
            <div class="shelf" data-module="carousel">
                <div class="shelf__track" data-carousel-track>
                    @foreach ($similar as $card)<div class="shelf__item" data-carousel-slide>@include('storefront::partials.card', ['card' => $card])</div>@endforeach
                </div>
                <button class="shelf__arrow shelf__arrow--prev" type="button" data-carousel-prev aria-label="Ramele anterioare"><x-site.icon name="chevron-left" /></button>
                <button class="shelf__arrow shelf__arrow--next" type="button" data-carousel-next aria-label="Ramele următoare"><x-site.icon name="chevron-right" /></button>
            </div>
        </section>
    @endif
    @php($reviews = app(\App\Modules\Reviews\Services\Reviews::class)->summary($product->id))
    @include('reviews::partials.section', ['reviewsProduct' => $product, 'reviewsTitle' => 'Recenzii'])
</div>
@php($ld = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name, 'url' => url($product->url()),
    'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
    'image' => $product->images->filter(fn ($i) => $i->media)->map(fn ($i) => url($i->media->bestUrl(1200)))->values()->all(),
    'description' => \App\Core\Support\Html::plain($product->short_description ?: $product->description, 500) ?: null,
    'sku' => ($default && ! $default['model']->sku_generated) ? $default['model']->sku : null,
    'offers' => $variants->map(fn ($v) => ['@type' => 'Offer', 'price' => number_format($v['price'] / 100, 2, '.', ''), 'priceCurrency' => app(\App\Modules\Regions\Services\Regions::class)->currency(), 'sku' => $v['model']->sku_generated ? null : $v['model']->sku, 'url' => url($product->url()),
        'availability' => match ($product->availability_mode) { 'stoc_propriu' => 'https://schema.org/InStock', 'furnizor', 'la_comanda' => 'https://schema.org/BackOrder', 'indisponibil' => 'https://schema.org/OutOfStock', default => null }])->all()])
{{-- 1.0.27: nota medie și recenziile publicate (doar dacă există) --}}
@php($ld += \App\Modules\Reviews\Services\Reviews::jsonLd($reviews))

@push('jsonld')
<script type="application/ld+json" nonce="{{ app('csp-nonce') }}">{!! json_encode(array_filter($ld, fn ($v) => $v !== null && $v !== []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
<script type="application/ld+json" nonce="{{ app('csp-nonce') }}">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_values(array_filter([
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ochelari și rame', 'item' => url('/rame/')],
    $product->brand ? ['@type' => 'ListItem', 'position' => 2, 'name' => $product->brand->name, 'item' => url($product->brand->url())] : null,
    ['@type' => 'ListItem', 'position' => $product->brand ? 3 : 2, 'name' => $product->name],
]))], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@endsection

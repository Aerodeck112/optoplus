<?php

namespace App\Modules\Pricing\Services;

use App\Core\Audit\Audit;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Configurator\Support\EyeRx;
use App\Modules\Lenses\Models\LensOffering;
use App\Modules\Pricing\Support\PricingContext;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * 1.0.29: lista de prețuri în CSV (pentru Excel: separator „;”, virgulă zecimală, UTF-8 cu BOM), separat pentru
 * rame (și accesorii) și pentru lentile. Prețul afișat clienților vine din PriceEngine (cu promoțiile automate active,
 * în lei). Costul de achiziție apare doar pentru cine are dreptul „Prețuri”. Exportul se auditează.
 */
class PriceListExport
{
    public function __construct(private PriceEngine $engine) {}

    public function frames(Request $request, User $user): StreamedResponse
    {
        $withCost = $user->can('catalog.prices');
        $q = Product::query()->where('type', '!=', Product::TYPE_LENS)
            ->with(['brand:id,name', 'variants' => fn ($v) => $v->orderBy('sort')->orderBy('id'), 'categories:id,name']);
        // aceleași filtre ca lista Catalog → Produse
        if ($term = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', '%'.addcslashes($term, '%_').'%')->orWhereHas('variants', fn ($v) => $v->where('sku', $term)));
        }
        foreach (['status', 'brand_id', 'availability_mode'] as $f) {
            if ($v = $request->query($f)) {
                $q->where($f, $v);
            }
        }
        Audit::log('pricing.price_list_exported', null, ['lista' => 'rame', 'filtre' => array_filter($request->only(['q', 'status', 'brand_id', 'availability_mode'])), 'cost' => $withCost]);
        $ctx = new PricingContext; // client final, în lei
        $status = ['published' => 'publicat', 'draft' => 'ciornă', 'archived' => 'retras'];
        $base = rtrim((string) config('optoplus.site.canonical_host'), '/');

        return $this->csv('preturi-rame-'.now()->format('Y-m-d').'.csv', function ($out) use ($q, $ctx, $status, $withCost, $base) {
            $this->row($out, ['Produs', 'Marcă', 'Categorie', 'Stare', 'Culoare', 'Cod (SKU)', 'Preț de bază (lei)', 'Preț afișat clienților (lei)', 'Reducere activă (lei)',
                'cost' => 'Cost achiziție (lei)', 'Stoc', 'Variantă activă', 'Link'], $withCost);
            $q->orderBy('name')->chunk(200, function ($products) use ($out, $ctx, $status, $withCost, $base) {
                foreach ($products as $p) {
                    foreach ($p->variants as $v) {
                        $shown = $v->is_active && $v->price > 0 ? $this->engine->displayPrice($v, $ctx) : null;
                        $this->row($out, [
                            $p->name, $p->brand?->name, $p->categories->pluck('name')->implode(', '), $status[$p->status] ?? $p->status,
                            $v->name, $v->sku_generated ? '' : $v->sku, $this->lei($v->price), $shown !== null ? $this->lei($shown) : '',
                            $shown !== null && $shown < (int) $v->price ? $this->lei((int) $v->price - $shown) : '',
                            'cost' => $v->cost !== null ? $this->lei($v->cost) : '',
                            $v->stock_qty === null ? 'negestionat' : (string) $v->stock_qty, $v->is_active ? 'da' : 'nu',
                            $p->status === 'published' ? $base.$p->url() : '',
                        ], $withCost);
                    }
                }
            });
        });
    }

    public function lenses(User $user): StreamedResponse
    {
        $withCost = $user->can('catalog.prices');
        Audit::log('pricing.price_list_exported', null, ['lista' => 'lentile', 'cost' => $withCost]);
        $offerings = LensOffering::with(['product', 'material', 'lensProduct.family', 'treatments.treatment'])
            ->orderBy('lens_product_id')->orderBy('sort')->orderBy('id')->get();
        // dioptriile cu „-” obișnuit (nu semnul minus tipografic), ca Excel să le citească drept numere
        $rx = fn ($v) => $v === null ? '' : str_replace('−', '-', EyeRx::format((int) $v));

        return $this->csv('preturi-lentile-'.now()->format('Y-m-d').'.csv', function ($out) use ($offerings, $rx, $withCost) {
            $this->row($out, ['Cod ofertă', 'Lentilă', 'Familie', 'Proveniență', 'Indice', 'Preț pereche (lei)', 'cost' => 'Cost pereche (lei)',
                'SPH de la', 'SPH până la', 'CYL de la', 'CYL până la', 'ADD de la', 'ADD până la', '|SPH|+|CYL| maxim', 'Stare ofertă', 'Lentilă publicată', 'Tratamente (preț)'], $withCost);
            foreach ($offerings as $o) {
                $origin = $o->product?->made_in_house ? 'Produsă în laboratorul Optoplus' : ($o->lensProduct?->from_stock ? 'Stoc existent' : 'Produs comercializat');
                $treatments = $o->treatments->map(fn ($t) => ($t->treatment?->name ?? 'tratament').': '.($t->is_included ? 'inclus' : $this->lei((int) $t->price).' lei').($t->status && $t->status !== 'activ' ? ' ('.$t->status.')' : ''))->implode('; ');
                $this->row($out, [
                    $o->code, $o->product?->name, $o->lensProduct?->family?->name, $origin, $o->material?->indexLabel(), $this->lei((int) $o->price),
                    'cost' => $o->cost !== null ? $this->lei((int) $o->cost) : '',
                    $rx($o->sph_min), $rx($o->sph_max), $rx($o->cyl_min), $rx($o->cyl_max), $rx($o->add_min), $rx($o->add_max), $rx($o->max_combined),
                    $o->status, $o->product?->status === 'published' ? 'da' : 'nu', $treatments,
                ], $withCost);
            }
        });
    }

    /** Un rând CSV; coloana cu cheia „cost” se scoate pentru cine nu are dreptul „Prețuri”. Valorile goale rămân pe loc. */
    private function row($out, array $cells, bool $withCost): void
    {
        if (! $withCost) {
            unset($cells['cost']);
        }
        fputcsv($out, array_map(fn ($c) => $c === null ? '' : (string) $c, array_values($cells)), ';', '"', '');
    }

    private function csv(string $name, callable $write): StreamedResponse
    {
        return response()->streamDownload(function () use ($write) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\u{FEFF}"); // Excel recunoaște diacriticele
            $write($out);
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store, private']);
    }

    private function lei(?int $bani): string
    {
        return $bani === null ? '' : number_format($bani / 100, 2, ',', '');
    }
}

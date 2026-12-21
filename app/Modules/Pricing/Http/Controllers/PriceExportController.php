<?php

namespace App\Modules\Pricing\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Pricing\Services\PriceListExport;
use Illuminate\Http\Request;

/** 1.0.29: exportul CSV al listei de prețuri — rame (cu filtrele din Catalog → Produse) și lentile. */
class PriceExportController extends Controller
{
    public function frames(Request $request, PriceListExport $export)
    {
        return $export->frames($request, $request->user());
    }

    public function lenses(Request $request, PriceListExport $export)
    {
        return $export->lenses($request->user());
    }
}

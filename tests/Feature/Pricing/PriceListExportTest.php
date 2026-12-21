<?php

namespace Tests\Feature\Pricing;

use App\Core\Audit\AuditLog;
use App\Modules\Catalog\Models\Brand;
use App\Modules\Identity\Roles;
use Tests\Concerns\BuildsCatalog;
use Tests\TestCase;

/** 1.0.29: lista de prețuri în CSV, separat pentru rame și pentru lentile. Date fictive. */
class PriceListExportTest extends TestCase
{
    use BuildsCatalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedLenses();
    }

    private function rows(string $csv): array
    {
        $this->assertStringStartsWith("\u{FEFF}", $csv, 'BOM pentru Excel');

        return array_map(fn ($l) => str_getcsv($l, ';', '"', ''), array_values(array_filter(explode("\n", substr($csv, 3)))));
    }

    public function test_frames_price_list_with_filters_and_cost_only_for_price_managers(): void
    {
        $brand = Brand::create(['name' => 'Marcă Fictivă', 'slug' => 'marca-fictiva-export']);
        $a = $this->frame(34990);
        $a->update(['sku' => 'FICT-EXP-1', 'sku_generated' => false, 'name' => 'Negru', 'cost' => 12000]);
        $a->product->update(['brand_id' => $brand->id]);
        $this->frame(19900); // altă marcă

        $this->actingAsRole(Roles::MANAGER);
        $this->get('/panou/catalog/produse')->assertOk()->assertSee('Export prețuri rame (CSV)');
        $res = $this->get('/panou/preturi/export/rame?brand_id='.$brand->id)->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $rows = $this->rows($res->streamedContent());
        $this->assertSame(['Produs', 'Marcă', 'Categorie', 'Stare', 'Culoare', 'Cod (SKU)', 'Preț de bază (lei)', 'Preț afișat clienților (lei)', 'Reducere activă (lei)', 'Cost achiziție (lei)', 'Stoc', 'Variantă activă', 'Link'], $rows[0]);
        $this->assertCount(2, $rows, 'doar rama mărcii filtrate');
        $this->assertSame(['Marcă Fictivă', 'publicat', 'Negru', 'FICT-EXP-1', '349,90', '349,90', '', '120,00'], [$rows[1][1], $rows[1][3], $rows[1][4], $rows[1][5], $rows[1][6], $rows[1][7], $rows[1][8], $rows[1][9]]);
        $this->assertTrue(AuditLog::where('action', 'pricing.price_list_exported')->exists());

        // o ramă fără culoare completată nu decalează coloanele
        $rows = $this->rows($this->get('/panou/preturi/export/rame')->assertOk()->streamedContent());
        $this->assertSame([13], array_values(array_unique(array_map('count', $rows))));

        // fără dreptul „Prețuri”: fără costul de achiziție
        $this->actingAsRole(Roles::VANZARI);
        $rows = $this->rows($this->get('/panou/preturi/export/rame')->assertOk()->streamedContent());
        $this->assertNotContains('Cost achiziție (lei)', $rows[0]);
        $this->assertSame([12], array_values(array_unique(array_map('count', $rows))));
    }

    public function test_lenses_price_list_shows_origin_ranges_and_treatments(): void
    {
        $this->actingAsRole(Roles::MANAGER);
        $this->get('/panou/lentile')->assertOk()->assertSee('Export prețuri lentile (CSV)');
        $rows = $this->rows($this->get('/panou/preturi/export/lentile')->assertOk()->streamedContent());
        $this->assertSame('Cod ofertă', $rows[0][0]);
        $mono = collect($rows)->first(fn ($r) => $r[0] === 'monofocal-standard-150');
        $this->assertNotNull($mono);
        $this->assertSame(['Lentile monofocale Standard', 'Monofocale', 'Stoc existent', '200,00'], [$mono[1], $mono[2], $mono[3], $mono[5]]);
        $prog = collect($rows)->first(fn ($r) => str_starts_with($r[0], 'progresiv'));
        $this->assertSame('Produsă în laboratorul Optoplus', $prog[3]);
        $this->assertStringContainsString('lei', end($prog), 'tratamentele cu prețul lor');

        $this->actingAsRole(Roles::EDITOR_SITE);
        $this->get('/panou/preturi/export/lentile')->assertForbidden();
    }
}

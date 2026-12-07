<?php

namespace Tests\Feature\Storefront;

use App\Modules\Catalog\Models\Product;
use App\Modules\Identity\Roles;
use App\Modules\Lenses\Models\LensProduct;
use Tests\Concerns\BuildsCatalog;
use Tests\TestCase;

/**
 * 1.0.28: monofocalele se livrează din stocul existent; doar lentilele speciale sunt „produse de noi”.
 * Siteul nu trebuie să afirme că produce lentilele din stoc.
 */
class LensOriginTest extends TestCase
{
    use BuildsCatalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedLenses();
    }

    public function test_single_vision_lenses_are_shown_as_stock_and_special_ones_as_made_by_us(): void
    {
        $mono = Product::where('slug', 'lentile-monofocal-standard')->firstOrFail();
        $prog = Product::where('slug', 'lentile-progresive')->firstOrFail();
        $this->assertFalse($mono->made_in_house);
        $this->assertTrue(LensProduct::where('product_id', $mono->id)->value('from_stock'));
        $this->assertTrue($prog->made_in_house);

        $this->get('/lentile/')->assertOk()->assertSee('Lentile speciale produse de noi')->assertSee('Stoc existent')->assertSee('Produsă de noi');
        $this->get($mono->url())->assertOk()->assertSee('Stoc existent')->assertDontSee('Lentilă specială, produsă în laboratorul Optoplus');
        $this->get($prog->url())->assertOk()->assertSee('Lentilă specială, produsă în laboratorul Optoplus');

        $frame = $this->frame(30000);
        $this->get($frame->product->url())->assertOk()
            ->assertSee('lentile monofocale din stocul existent')->assertSee('Lentile speciale produse în laboratorul nostru')
            ->assertDontSee('Cu lentile produse în laboratorul nostru');
    }

    public function test_origin_can_be_changed_in_the_panel(): void
    {
        $mono = Product::where('slug', 'lentile-monofocal-standard')->firstOrFail();
        $this->actingAsRole(Roles::MANAGER);
        $this->get('/panou/lentile')->assertOk()->assertSee('Proveniența afișată clienților')->assertSee('Stoc existent');
        $this->post('/panou/lentile/produse/'.$mono->id.'/provenienta', ['provenienta' => 'laborator'])->assertRedirect();
        $this->assertTrue($mono->fresh()->made_in_house);
        $this->assertFalse(LensProduct::where('product_id', $mono->id)->value('from_stock'));
        $this->post('/panou/lentile/produse/'.$mono->id.'/provenienta', ['provenienta' => 'stoc']);
        $this->assertFalse($mono->fresh()->made_in_house);
        $this->assertTrue(LensProduct::where('product_id', $mono->id)->value('from_stock'));
        $this->post('/panou/lentile/produse/'.$mono->id.'/provenienta', ['provenienta' => 'inventat'])->assertSessionHasErrors('provenienta');
    }
}

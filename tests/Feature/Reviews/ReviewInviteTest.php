<?php

namespace Tests\Feature\Reviews;

use App\Core\Audit\AuditLog;
use App\Modules\Identity\Roles;
use App\Modules\Orders\Models\Order;
use App\Modules\Reviews\Models\Review;
use App\Modules\Reviews\Notifications\ReviewRequest;
use App\Modules\Reviews\Services\ReviewInvite;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\Concerns\BuildsCatalog;
use Tests\TestCase;

/** 1.0.28: cod QR / link de recenzie după comandă. Date fictive. */
class ReviewInviteTest extends TestCase
{
    use BuildsCatalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\CatalogBaseSeeder::class);
        config(['optoplus.site.canonical_host' => 'https://magazin.demo.optoplus.invalid']);
    }

    private function order(string $locale = 'ro'): array
    {
        $frame = $this->frame(30000);
        $order = Order::create(['number' => 'OP-2026-44444', 'uuid' => (string) Str::uuid(), 'email' => 'maria.fictiva@demo.optoplus.invalid', 'locale' => $locale,
            'payment_method' => 'ramburs', 'subtotal' => 30000, 'total' => 30000, 'billing_address' => ['name' => 'Maria Fictivescu'], 'idempotency_key' => Str::random(40), 'pricing_version' => '1.0']);
        DB::table('order_items')->insert(['order_id' => $order->id, 'variant_id' => $frame->id, 'kind' => 'product', 'name' => 'Ramă', 'quantity' => 1,
            'unit_price' => 30000, 'line_total' => 30000, 'vat_rate_bp' => 0, 'vat_amount' => 0, 'snapshot' => '{}', 'created_at' => now(), 'updated_at' => now()]);

        return [$order, $frame];
    }

    public function test_customer_reviews_from_the_qr_page_as_verified_purchase(): void
    {
        [$order, $frame] = $this->order();
        $link = app(ReviewInvite::class)->link($order);
        $token = $order->fresh()->review_token;
        $this->assertSame('https://magazin.demo.optoplus.invalid/recenzie/'.$token.'/', $link);
        $this->assertSame(32, strlen($token));

        $this->get('/recenzie/'.$token.'/')->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('Maria')->assertSee($frame->product->name)->assertSee('OP-2026-44444')
            ->assertDontSee('maria.fictiva@demo.optoplus.invalid')->assertDontSee('Fictivescu');
        $this->get('/recenzie/'.Str::random(32).'/')->assertNotFound();

        $this->post('/recenzii/', ['cod' => $token, 'produs' => $frame->product_id, 'nota' => 5, 'mesaj' => 'Ochelarii sunt perfecți, mulțumesc!', 'nume' => 'Maria', 'acord' => '1'])->assertRedirect();
        $review = Review::firstOrFail();
        $this->assertTrue($review->verified);
        $this->assertSame($order->id, $review->order_id);
        $this->assertSame('invitatie', $review->source);
        $this->assertSame('maria.fictiva@demo.optoplus.invalid', $review->email);
        $this->get('/recenzie/'.$token.'/')->assertOk()->assertSee('Ați lăsat deja o recenzie pentru această ramă');

        // cod inventat → refuzat
        $this->post('/recenzii/', ['cod' => Str::random(32), 'nota' => 5, 'mesaj' => 'Text de test fictiv.', 'nume' => 'Ion', 'acord' => '1'])->assertNotFound();
        // pagina generală
        $this->get('/recenzie/')->assertOk()->assertSee('Cum a fost experiența cu Optoplus?');
    }

    public function test_panel_shows_qr_prints_card_and_emails_the_request(): void
    {
        Notification::fake();
        [$order] = $this->order('hu');
        $this->actingAsRole(Roles::MANAGER);
        $this->get('/panou/comenzi/'.$order->uuid)->assertOk()->assertSee('Recenzie de la client')->assertSee('<svg', false)
            ->assertSee('https://magazin.demo.optoplus.invalid/hu/recenzie/', false);
        $this->get('/panou/recenzii/qr/comanda/'.$order->uuid)->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
        $this->get('/panou/recenzii/fisa/comanda/'.$order->uuid)->assertOk()->assertSee('OP-2026-44444')->assertSee('<svg', false);
        $this->get('/panou/recenzii')->assertOk()->assertSee('Cod QR pentru recenzii');
        $this->get('/panou/recenzii/fisa/general?limba=en')->assertOk()->assertSee('/en/recenzie/', false);

        $this->post('/panou/recenzii/invitatie/'.$order->uuid)->assertRedirect();
        $this->assertNotNull($order->fresh()->review_requested_at);
        Notification::assertSentOnDemand(ReviewRequest::class, fn ($n, $ch, $notifiable) => $notifiable->routes['mail'] === 'maria.fictiva@demo.optoplus.invalid' && $n->locale === 'hu');
        $this->assertTrue(AuditLog::where('action', 'reviews.invite_sent')->exists());

        $this->actingAsRole(Roles::EDITOR_SITE);
        $this->get('/panou/recenzii/qr/comanda/'.$order->uuid)->assertForbidden();
    }
}

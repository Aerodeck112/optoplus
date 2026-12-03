<?php

namespace App\Modules\Reviews\Services;

use App\Modules\Catalog\Models\Product;
use App\Modules\I18n\Support\Locales;
use App\Modules\Orders\Models\Order;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * 1.0.28: invitația la recenzie după comandă. Linkul /recenzie/<cod>/ (cod aleator de 32 de caractere, fără date
 * personale în adresă) duce la o pagină cu ramele din comandă și formularul de recenzie; recenziile de acolo sunt
 * „cumpărare verificată”. Pentru fișa din colet, același link ca cod QR (SVG, se tipărește clar la orice mărime).
 */
class ReviewInvite
{
    public function token(Order $order): string
    {
        if (! $order->review_token) {
            do {
                $token = Str::random(32);
            } while (Order::where('review_token', $token)->exists());
            $order->forceFill(['review_token' => $token])->save();
        }

        return $order->review_token;
    }

    /** Linkul pentru comandă, în limba comenzii (ro / en / hu). */
    public function link(Order $order): string
    {
        $locale = in_array($order->locale, ['en', 'hu'], true) ? $order->locale : 'ro';

        return self::base().Locales::path($locale, '/recenzie/'.$this->token($order).'/');
    }

    /** Linkul general (fără comandă), pentru fluturași, vitrină etc. */
    public static function generalLink(string $locale = 'ro'): string
    {
        return self::base().Locales::path($locale, '/recenzie/');
    }

    public static function qrSvg(string $url, int $size = 320): string
    {
        $svg = (new Writer(new ImageRenderer(new RendererStyle($size, 2), new SvgImageBackEnd)))->writeString($url);

        return preg_replace('/^<\?xml[^>]*>\s*/', '', $svg);
    }

    /** Ramele și accesoriile din comandă (o singură dată fiecare), inclusiv rama din ochelarii configurați. */
    public function products(Order $order): Collection
    {
        $variantIds = DB::table('order_items')->where('order_id', $order->id)->whereNotNull('variant_id')->pluck('variant_id')
            ->merge(DB::table('order_items')->join('configurations', 'configurations.id', '=', 'order_items.configuration_id')
                ->where('order_items.order_id', $order->id)->whereNotNull('configurations.frame_variant_id')->pluck('configurations.frame_variant_id'));
        $productIds = DB::table('product_variants')->whereIn('id', $variantIds->unique())->pluck('product_id')->unique();

        return Product::published()->whereIn('id', $productIds)->whereIn('type', [Product::TYPE_FRAME, Product::TYPE_ACCESSORY])
            ->with(['images' => fn ($i) => $i->where('status', 'ready')->with('media'), 'brand'])->get();
    }

    private static function base(): string
    {
        return rtrim((string) config('optoplus.site.canonical_host'), '/');
    }
}

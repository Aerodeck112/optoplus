<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Core\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Modules\Orders\Models\Order;
use App\Modules\Reviews\Notifications\ReviewRequest;
use App\Modules\Reviews\Services\ReviewInvite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/** 1.0.28: codul QR și fișa de tipărit pentru recenzii (pe comandă sau general) și cererea de recenzie pe email. */
class ReviewInviteController extends Controller
{
    public function orderQr(string $uuid, ReviewInvite $invite)
    {
        $order = Order::where('uuid', $uuid)->firstOrFail();

        return response(ReviewInvite::qrSvg($invite->link($order), 600), 200, [
            'Content-Type' => 'image/svg+xml', 'Content-Disposition' => 'attachment; filename="recenzie-'.$order->number.'.svg"', 'Cache-Control' => 'no-store, private',
        ]);
    }

    public function orderCard(string $uuid, ReviewInvite $invite)
    {
        $order = Order::where('uuid', $uuid)->firstOrFail();
        Audit::log('reviews.invite_card', $order, []);

        return $this->card($invite->link($order), $order, in_array($order->locale, ['en', 'hu'], true) ? $order->locale : 'ro');
    }

    public function generalQr(Request $request)
    {
        $locale = in_array($request->query('limba'), ['en', 'hu'], true) ? $request->query('limba') : 'ro';

        return response(ReviewInvite::qrSvg(ReviewInvite::generalLink($locale), 600), 200, [
            'Content-Type' => 'image/svg+xml', 'Content-Disposition' => 'attachment; filename="recenzie-optoplus-'.$locale.'.svg"',
        ]);
    }

    public function generalCard(Request $request)
    {
        $locale = in_array($request->query('limba'), ['en', 'hu'], true) ? $request->query('limba') : 'ro';

        return $this->card(ReviewInvite::generalLink($locale), null, $locale);
    }

    public function send(Request $request, string $uuid)
    {
        $order = Order::where('uuid', $uuid)->firstOrFail();
        abort_if($order->commercial_status === 'anulata', 422, 'Comanda este anulată.');
        Notification::route('mail', $order->email)->notify((new ReviewRequest($order->id))->locale(in_array($order->locale, ['ro', 'en', 'hu'], true) ? $order->locale : 'ro'));
        $order->forceFill(['review_requested_at' => now()])->save();
        Audit::log('reviews.invite_sent', $order, []);

        return back()->with('status', 'Cererea de recenzie a fost trimisă pe emailul clientului.');
    }

    private function card(string $url, ?Order $order, string $locale)
    {
        return response()->view('reviews::panel.card', ['url' => $url, 'order' => $order, 'locale' => $locale, 'qr' => ReviewInvite::qrSvg($url, 420)])
            ->header('Cache-Control', 'no-store, private');
    }
}

<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Core\Notifications\StaffAlert;
use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use App\Modules\Reviews\Services\ReviewInvite;
use App\Modules\Reviews\Models\Review;
use App\Modules\Reviews\Services\Reviews;
use Illuminate\Http\Request;

/**
 * Recenzie trimisă de pe site, fără cont. Nu se publică direct: o verifică echipa (spam, limbaj, date personale).
 * Recenziile negative nu se resping pentru că sunt negative (ar induce în eroare clienții).
 */
class ReviewController extends Controller
{
    /** 1.0.28: pagina generală „Lăsați-ne o recenzie” (pentru codul QR de pe fluturași, vitrină etc.). */
    public function general(Reviews $reviews)
    {
        return response()->view('reviews::invite', ['order' => null, 'products' => collect(), 'code' => null, 'firstName' => null,
            'done' => [], 'shopDone' => false, 'shop' => $reviews->summary(null, 3)]);
    }

    /** 1.0.28: pagina de recenzie pentru o comandă (din QR-ul de pe fișa din colet sau din email). */
    public function invite(string $token, Reviews $reviews, ReviewInvite $invite)
    {
        $order = Order::where('review_token', $token)->where('commercial_status', '!=', 'anulata')->firstOrFail();
        $done = Review::where('order_id', $order->id)->whereNotNull('product_id')->pluck('product_id')->all();
        $name = trim((string) ($order->billing_address['name'] ?? $order->shipping_address['name'] ?? ''));

        return response()->view('reviews::invite', [
            'order' => $order, 'products' => $invite->products($order), 'code' => $token,
            'firstName' => $name !== '' ? preg_split('/\s+/u', $name)[0] : null,
            'done' => $done, 'shopDone' => Review::where('source', 'invitatie')->where('order_id', $order->id)->whereNull('product_id')->exists(),
            'shop' => $reviews->summary(null, 3),
        ])->header('Cache-Control', 'no-store, private')->header('X-No-Page-Cache', '1')->header('X-Robots-Tag', 'noindex');
    }

    public function store(Request $request, Reviews $reviews)
    {
        if (filled($request->input('website'))) {
            // câmp-capcană completat → robot; răspundem la fel, fără să salvăm
            return back()->with('status', 'Mulțumim! Recenzia apare pe site după ce o verificăm.')->withFragment('recenzii');
        }
        $data = $request->validate([
            'produs' => ['nullable', 'integer'],
            'cod' => ['nullable', 'string', 'size:32', 'alpha_num'],
            'nota' => ['required', 'integer', 'between:1,5'],
            'titlu' => ['nullable', 'string', 'max:120'],
            'mesaj' => ['required', 'string', 'min:10', 'max:2000'],
            'nume' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'acord' => ['accepted'],
        ], [
            'nota.required' => 'Alegeți o notă de la 1 la 5 stele.',
            'mesaj.required' => 'Scrieți câteva cuvinte despre experiența dumneavoastră.',
            'mesaj.min' => 'Mesajul este prea scurt (cel puțin 10 caractere).',
            'nume.required' => 'Completați numele.',
            'email.email' => 'Adresa de email nu este validă.',
            'acord.accepted' => 'Bifați acordul pentru publicarea recenziei.',
        ]);
        if (preg_match_all('~https?://|www\.~i', $data['mesaj'].' '.($data['titlu'] ?? '')) > 1) {
            return back()->withInput()->withErrors(['mesaj' => 'Mesajul nu poate conține linkuri.'])->withFragment('recenzii');
        }
        $product = isset($data['produs']) ? Product::published()->find($data['produs']) : null;
        abort_if(isset($data['produs']) && ! $product, 404);
        // 1.0.28: de pe pagina de invitație (QR / email): comanda e cunoscută, emailul vine din comandă
        $invited = isset($data['cod']) ? Order::where('review_token', $data['cod'])->first() : null;
        abort_if(isset($data['cod']) && ! $invited, 404);
        if ($invited) {
            $data['email'] = $invited->email;
        }

        $orderId = $reviews->verifiedOrder($data['email'] ?? null, $product);
        $review = Review::create([
            'product_id' => $product?->id, 'rating' => (int) $data['nota'], 'title' => $data['titlu'] ?? null,
            'body' => trim($data['mesaj']), 'name' => trim($data['nume']), 'email' => isset($data['email']) ? mb_strtolower($data['email']) : null,
            'locale' => in_array(app()->getLocale(), ['ro', 'en', 'hu'], true) ? app()->getLocale() : 'ro',
            'verified' => $orderId !== null, 'order_id' => $orderId, 'source' => $invited ? 'invitatie' : 'site',
            'ip_hash' => $request->ip() ? hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')) : null,
        ]);
        StaffAlert::send('Recenzie nouă de verificat', array_values(array_filter([
            ($product ? 'Produs: '.$product->name : 'Despre magazin (prima pagină)').' · '.str_repeat('★', $review->rating).str_repeat('☆', 5 - $review->rating),
            $review->name.($review->verified ? ' (cumpărare verificată)' : ''),
            mb_substr($review->body, 0, 400),
            'Recenzia apare pe site doar după ce o publicați din panou.',
        ])), url('/panou/recenzii?stare=noua'));

        return back()->with('status', 'Mulțumim! Recenzia apare pe site după ce o verificăm.')->with('review_sent', true)->withFragment('recenzii');
    }
}

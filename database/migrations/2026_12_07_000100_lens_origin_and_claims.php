<?php

use App\Modules\I18n\Support\TranslationSeed;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1.0.28 (cerut de Optoplus, 2026-12-07): lentilele monofocale se livrează din stocul existent, nu sunt produse în
 * laboratorul Optoplus; doar lentilele speciale (progresive, degresive, bifocale) sunt produse de Optoplus. Ca să nu
 * inducem cumpărătorii în eroare:
 *  - lens_products.from_stock („Stoc existent”); monofocalele: din stoc, nu „produse de noi”;
 *  - textele salvate (paginile, banda de sus, ciorna termenilor) spun „lentile speciale produse de noi”.
 * Doar Schema/DB: rulează cu codul versiunii vechi în memorie.
 */
return new class extends Migration
{
    private const TEXT = [
        'Lentile produse de noi' => 'Lentile speciale produse de noi',
        'lentile produse de noi' => 'lentile speciale produse de noi',
        'Lentilele le facem în laboratorul nostru' => 'Lentilele speciale le facem în laboratorul nostru',
        'Lentile produse în laboratorul nostru' => 'Lentile speciale produse în laboratorul nostru',
        'Lentile produse în laboratorul propriu' => 'Lentile speciale produse în laboratorul propriu',
        'Lentilele se fac aici, în laboratorul nostru' => 'Lentilele speciale se fac aici, în laboratorul nostru',
        'cu lentile făcute după rețetă în laboratorul nostru' => 'cu lentile potrivite rețetei',
        'lentile de vedere produse în laboratorul Optoplus după rețeta dumneavoastră' => 'lentile de vedere după rețeta dumneavoastră (lentilele speciale — progresive, degresive, bifocale — sunt produse în laboratorul Optoplus; lentilele monofocale provin din stocul existent)',
        '(rama aleasă împreună cu lentilele produse de noi)' => '(rama aleasă împreună cu lentilele)',
        'Lentile din laboratorul nostru' => 'Lentile speciale din laboratorul nostru',
    ];

    public function up(): void
    {
        if (Schema::hasTable('lens_products') && ! Schema::hasColumn('lens_products', 'from_stock')) {
            Schema::table('lens_products', fn (Blueprint $t) => $t->boolean('from_stock')->default(false)->after('supply_form')->comment('Lentilă livrată din stocul existent (nu produsă de Optoplus)'));
        }
        if (Schema::hasTable('lens_families')) {
            $mono = DB::table('lens_families')->where('code', 'monofocal')->value('id');
            if ($mono) {
                $ids = DB::table('lens_products')->where('family_id', $mono)->pluck('product_id');
                DB::table('lens_products')->whereIn('product_id', $ids)->update(['from_stock' => true, 'updated_at' => now()]);
                DB::table('products')->whereIn('id', $ids)->update(['made_in_house' => false, 'updated_at' => now()]);
            }
        }

        // texte salvate: paginile (toate versiunile), titlurile, banda de sus
        foreach (DB::table('cms_page_versions')->get(['id', 'title', 'blocks', 'seo']) as $v) {
            $new = ['title' => $this->fix($v->title), 'blocks' => $this->fixJson($v->blocks), 'seo' => $this->fixJson($v->seo)];
            if ($new['title'] !== $v->title || $new['blocks'] !== $v->blocks || $new['seo'] !== $v->seo) {
                DB::table('cms_page_versions')->where('id', $v->id)->update($new);
            }
        }
        foreach (DB::table('cms_pages')->get(['id', 'title']) as $p) {
            if (($t = $this->fix($p->title)) !== $p->title) {
                DB::table('cms_pages')->where('id', $p->id)->update(['title' => $t, 'updated_at' => now()]);
            }
        }
        $topbar = DB::table('settings')->where('key', 'site.topbar_text')->value('value');
        if (is_string($topbar)) {
            $text = json_decode($topbar, true);
            if (is_string($text) && ($fixed = $this->fix($text)) !== $text) {
                DB::table('settings')->where('key', 'site.topbar_text')->update(['value' => json_encode($fixed, JSON_UNESCAPED_UNICODE), 'updated_at' => now()]);
            }
        }

        if (Schema::hasTable('translations')) {
            if (! class_exists(TranslationSeed::class)) {
                require_once dirname(__DIR__, 2).'/app/Modules/I18n/Support/TranslationSeed.php';
            }
            TranslationSeed::run(dirname(__DIR__, 2).'/database/content/i18n');
            Cache::forever('i18n.version', (int) Cache::get('i18n.version', 0) + 1);
        }
        Cache::forget('optoplus.settings');
        Cache::forever('pagecache.generation', (int) Cache::get('pagecache.generation', 1) + 1);
    }

    public function down(): void
    {
        // textele corectate rămân corectate
    }

    private function fix(?string $s): ?string
    {
        return $s === null ? null : strtr($s, self::TEXT);
    }

    private function fixJson(?string $json): ?string
    {
        if ($json === null || $json === '') {
            return $json;
        }
        $data = json_decode($json, true);
        if (! is_array($data)) {
            return $this->fix($json);
        }
        $changed = false;
        array_walk_recursive($data, function (&$value) use (&$changed) {
            if (is_string($value) && ($f = $this->fix($value)) !== $value) {
                $value = $f;
                $changed = true;
            }
        });

        return $changed ? json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $json;
    }
};

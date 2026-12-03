<?php

use App\Modules\I18n\Support\TranslationSeed;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * 1.0.28: invitația la recenzie după comandă (cod QR pe fișa din colet sau link pe email). Fiecare comandă primește,
 * la nevoie, un cod aleator (review_token) pentru pagina /recenzie/<cod>/; recenziile lăsate de acolo sunt
 * „cumpărare verificată”. Doar Schema: rulează cu codul versiunii vechi în memorie.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'review_token')) {
                $table->char('review_token', 32)->nullable()->unique('orders_review_token_unique')->comment('Codul paginii de recenzie (QR)');
            }
            if (! Schema::hasColumn('orders', 'review_requested_at')) {
                $table->timestamp('review_requested_at')->nullable()->comment('Când s-a trimis clientului cererea de recenzie pe email');
            }
        });
        if (Schema::hasTable('reviews') && ! Schema::hasColumn('reviews', 'source')) {
            Schema::table('reviews', fn (Blueprint $table) => $table->string('source', 20)->nullable()->after('locale')->comment('site | invitatie (QR / email)'));
        }
        if (Schema::hasTable('translations')) {
            if (! class_exists(TranslationSeed::class)) {
                require_once dirname(__DIR__, 2).'/app/Modules/I18n/Support/TranslationSeed.php';
            }
            TranslationSeed::run(dirname(__DIR__, 2).'/database/content/i18n');
            Cache::forever('i18n.version', (int) Cache::get('i18n.version', 0) + 1);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('orders_review_token_unique');
            $table->dropColumn(['review_token', 'review_requested_at']);
        });
    }
};

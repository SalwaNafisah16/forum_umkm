
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->time('promo_start_time')->nullable()->after('promo_start_date');
            $table->time('promo_end_time')->nullable()->after('promo_end_date');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'promo_start_time',
                'promo_end_time',
            ]);
        });
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkm_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('umkm_profiles', 'alamat')) {
                $table->string('alamat')->nullable();
            }

            if (!Schema::hasColumn('umkm_profiles', 'latitude')) {
                $table->string('latitude')->nullable();
            }

            if (!Schema::hasColumn('umkm_profiles', 'longitude')) {
                $table->string('longitude')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data lokasi tetap aman.
    }
};

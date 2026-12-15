
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE forum_posts
            MODIFY type ENUM(
                'umkm',
                'mahasiswa',
                'diskusi',
                'promosi',
                'event'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE forum_posts
            MODIFY type ENUM(
                'umkm',
                'mahasiswa'
            ) NOT NULL
        ");
    }
};

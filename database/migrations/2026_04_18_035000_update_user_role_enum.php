<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Untuk enum di MySQL, kita harus menggunakan command raw atau library doctrine/dbal
        // Cara paling aman tanpa dependensi tambahan adalah raw change
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'penjual', 'pembeli', 'kurir') DEFAULT 'pembeli'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'penjual', 'pembeli') DEFAULT 'pembeli'");
    }
};

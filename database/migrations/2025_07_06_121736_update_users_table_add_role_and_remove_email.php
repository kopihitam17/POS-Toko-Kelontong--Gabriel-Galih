<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('email'); // hapus kolom email
            $table->string('role')->default('kasir'); // tambahkan kolom role
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->unique()->nullable(); // tambahkan kembali email jika rollback
            $table->dropColumn('role'); // hapus kolom role saat rollback
        });
    }
};


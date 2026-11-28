<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penanda kapan seorang user terakhir terlihat aktif.
 *
 * Diperbarui tiap kali browser user menanyakan pesan baru di forum.
 * Dipakai untuk menampilkan jumlah orang yang sedang online.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'last_seen_at')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_seen_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'last_seen_at')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_last_seen_at_index');
            $table->dropColumn('last_seen_at');
        });
    }
};

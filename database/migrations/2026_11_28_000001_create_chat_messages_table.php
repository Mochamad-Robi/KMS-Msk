<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pesan untuk Forum Obrolan Umum.
 *
 * Catatan: pesan yang dihapus TIDAK benar-benar hilang dari database.
 * Kolom deleted_at hanya menandai bahwa pesan disembunyikan, supaya
 * kalau suatu saat ada masalah, isinya masih bisa ditelusuri.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('chat_messages')) {
            return;
        }

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->text('body');

            // Diisi id user yang menghapus (admin atau pemilik pesan).
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Dipakai saat memuat 50 pesan terakhir.
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};

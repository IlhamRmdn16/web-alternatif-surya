<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Pengaman: bila tabel FAQ sempat terhapus (migration "hapus_faq" dari versi sebelumnya),
     * buat ulang tabelnya. Bila tabel masih ada, tidak ada yang berubah.
     */
    public function up(): void
    {
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $t) {
                $t->id();
                $t->string('question');
                $t->text('answer');
                $t->unsignedInteger('sort')->default(0);
                $t->boolean('is_active')->default(true);
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tidak ada yang perlu dibatalkan.
    }
};

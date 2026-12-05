<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        // Nomor telepon dealer ditiadakan: satu-satunya nomor adalah WhatsApp Sales Counter (Rian Fitriana)
        DB::table('settings')->where('key', 'phone')->delete();

        // Kalimat testimoni: sebelumnya "untuk dealer", sekarang "untuk Rian". Hanya diganti bila masih teks bawaan.
        DB::table('settings')
            ->where('key', 'testimonial_text')
            ->where('value', 'Dealer motor Honda terpercaya di Garut. Terima kasih atas kepercayaan Anda.')
            ->update([
                'value' => 'Testimoni konsumen untuk Rian Fitriana, Sales Counter Surya Wijaya. Terima kasih atas kepercayaan Anda.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Pengaturan yang dihapus tidak dikembalikan.
    }
};

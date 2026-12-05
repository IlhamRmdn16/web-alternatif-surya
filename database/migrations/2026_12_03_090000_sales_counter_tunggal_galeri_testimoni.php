<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration {
    public function up(): void
    {
        // 1) Tabel foto (testimoni beranda + galeri Tentang Dealer + galeri Tentang Sales Counter)
        if (! Schema::hasTable('photos')) {
            Schema::create('photos', function (Blueprint $t) {
                $t->id();
                $t->string('group', 30)->index();   // testimonial | dealer | sales
                $t->string('path');
                $t->string('caption')->nullable();
                $t->unsignedInteger('sort')->default(0);
                $t->boolean('is_active')->default(true);
                $t->timestamps();
            });
        }

        // 2) Daftar sales counter dihapus: sekarang hanya satu, Rian Fitriana (profil diatur di Admin > Tentang Sales Counter)
        if (Schema::hasTable('sales_contacts')) {
            try {
                foreach (DB::table('sales_contacts')->whereNotNull('photo')->pluck('photo') as $photo) {
                    Storage::disk('public')->delete($photo);
                }
            } catch (\Throwable $e) {
                // file foto lama gagal dihapus: abaikan, tabel tetap dihapus
            }
            Schema::drop('sales_contacts');
        }

        if (! Schema::hasTable('settings')) {
            return;
        }

        // 3) Pengaturan baru untuk blok testimoni di beranda (hanya dibuat jika belum ada)
        $defaults = [
            'testimonial_count' => '5.000',
            'testimonial_text'  => 'Testimoni konsumen untuk Rian Fitriana, Sales Counter Surya Wijaya. Terima kasih atas kepercayaan Anda.',
        ];
        foreach ($defaults as $key => $value) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert(['key' => $key, 'value' => $value, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        // 4) Kalimat pengantar beranda: ganti HANYA bila masih teks bawaan lama (teks yang sudah Anda ubah sendiri tidak disentuh)
        $oldIntro = 'HondaGarut.id adalah website resmi CV. Surya Wijaya Sejahtera, dealer motor Honda di Garut sejak 1991. Lihat harga setiap tipe, pilihan warna, promo terbaru, dan konsultasikan pembelian atau simulasi kredit langsung dengan tim kami.';
        $newIntro = 'HondaGarut.id adalah website resmi CV. Surya Wijaya Sejahtera, dealer motor Honda di Garut sejak 1991, dikelola oleh Sales Counter Surya Wijaya, Rian Fitriana. Lihat harga setiap tipe, pilihan warna, promo terbaru, dan konsultasikan pembelian atau simulasi kredit langsung dengan Rian.';
        DB::table('settings')->where('key', 'home_intro')->where('value', $oldIntro)
            ->update(['value' => $newIntro, 'updated_at' => now()]);

        // 5) Kebijakan Privasi yang sudah tersimpan: sebut sales counter, bukan "admin"
        if (Schema::hasTable('pages')) {
            $page = DB::table('pages')->where('slug', 'kebijakan-privasi')->first();
            if ($page) {
                $c = str_replace(
                    ['WhatsApp admin kami (atau call center)'],
                    ['WhatsApp Sales Counter Surya Wijaya, Rian Fitriana (atau call center)'],
                    $page->content
                );
                if ($c !== $page->content) {
                    DB::table('pages')->where('id', $page->id)->update(['content' => $c, 'updated_at' => now()]);
                }
            }
        }
    }

    public function down(): void
    {
        // Tabel sales_contacts yang dihapus tidak dibuat ulang (daftar sales sengaja ditiadakan).
        Schema::dropIfExists('photos');
    }
};

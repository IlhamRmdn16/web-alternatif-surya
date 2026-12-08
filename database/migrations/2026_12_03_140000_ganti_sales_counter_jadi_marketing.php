<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Urutan penting: kalimat yang lebih panjang diganti lebih dulu. */
    private const PAIRS = [
        ['dikelola oleh Sales Counter Surya Wijaya, yaitu Rian Fitriana', 'dikelola oleh salah satu marketing kami, yaitu Rian Fitriana'],
        ['dikelola oleh Sales Counter Surya Wijaya, Rian Fitriana', 'dikelola oleh salah satu marketing kami, Rian Fitriana'],
        ['Sales Counter', 'Marketing'],
        ['Sales counter', 'Marketing'],
        ['sales counter', 'marketing'],
    ];

    private function convert(string $text): string
    {
        foreach (self::PAIRS as [$from, $to]) {
            $text = str_replace($from, $to, $text);
        }
        return $text;
    }

    public function up(): void
    {
        // Pengaturan & profil yang sudah tersimpan: kalimat pengantar beranda, kalimat testimoni, profil Rian
        if (Schema::hasTable('settings')) {
            foreach (['home_intro', 'testimonial_text', 'about_sales'] as $key) {
                $value = DB::table('settings')->where('key', $key)->value('value');
                if (is_string($value) && $value !== '') {
                    $new = $this->convert($value);
                    if ($new !== $value) {
                        DB::table('settings')->where('key', $key)->update(['value' => $new, 'updated_at' => now()]);
                    }
                }
            }
        }

        // Kebijakan Privasi yang sudah tersimpan
        if (Schema::hasTable('pages')) {
            $page = DB::table('pages')->where('slug', 'kebijakan-privasi')->first();
            if ($page) {
                $new = $this->convert($page->content);
                if ($new !== $page->content) {
                    DB::table('pages')->where('id', $page->id)->update(['content' => $new, 'updated_at' => now()]);
                }
            }
        }

        // Label tujuan pada prospek lama
        if (Schema::hasTable('prospects')) {
            DB::table('prospects')->where('sales_name', 'Sales Counter Rian Fitriana')->update(['sales_name' => 'Marketing Rian Fitriana']);
        }
    }

    public function down(): void
    {
        // Teks yang sudah diganti tidak dikembalikan.
    }
};

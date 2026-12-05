<?php

namespace App\Support;

use App\Models\Setting;

class AboutSales
{
    /** Isi awal halaman Tentang Sales Counter (Rian Fitriana). Semuanya bisa diubah di Admin > Tentang Sales Counter. */
    public static function defaults(): array
    {
        return [
            'name'      => Helpers::SALES_NAME,
            'role'      => Helpers::SALES_LABEL,
            'eyebrow'   => 'Kenali sales counter Anda',
            'headline'  => 'Halo, saya Rian Fitriana.',
            'intro'     => 'Sales Counter Surya Wijaya yang siap membantu Anda memilih motor Honda sesuai kebutuhan dan anggaran, langsung lewat WhatsApp.',
            'bio'       => "Saya Rian Fitriana, Sales Counter di dealer motor Honda Surya Wijaya, Garut. Website HondaGarut.id ini dikelola oleh saya bersama tim Surya Wijaya, sehingga setiap pertanyaan Anda akan dijawab langsung, bukan oleh sistem otomatis.\n\nSilakan tanyakan stok, harga, promo, hingga simulasi kredit. Saya akan bantu dari memilih tipe dan warna sampai motor siap Anda bawa pulang.",
            'highlights' => "Konsultasi pilihan motor sesuai kebutuhan dan anggaran\nInformasi harga, stok, dan promo terbaru\nSimulasi kredit: DP, tenor, dan angsuran\nPendampingan sampai motor diserahkan",
            'cta'       => 'Chat Rian via WhatsApp',
            'photo'     => null,
            'seo_title' => 'Tentang Sales Counter - Rian Fitriana, Surya Wijaya Honda Garut',
            'seo_description' => 'Kenalan dengan Rian Fitriana, Sales Counter Surya Wijaya, dealer motor Honda Garut. Konsultasi harga, promo, dan simulasi kredit motor Honda langsung via WhatsApp.',
        ];
    }

    public static function get(): array
    {
        $stored = json_decode((string) Setting::where('key', 'about_sales')->value('value'), true);
        return array_replace(self::defaults(), is_array($stored) ? $stored : []);
    }
}

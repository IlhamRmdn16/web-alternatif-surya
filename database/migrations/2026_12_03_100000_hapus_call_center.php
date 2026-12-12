<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Nomor call center ditiadakan: hapus pengaturannya
        if (Schema::hasTable('settings')) {
            DB::table('settings')->where('key', 'call_center')->delete();
        }

        // Kebijakan Privasi yang sudah tersimpan: buang sebutan "(atau call center)"
        if (Schema::hasTable('pages')) {
            $page = DB::table('pages')->where('slug', 'kebijakan-privasi')->first();
            if ($page) {
                $c = str_replace(' (atau call center)', '', $page->content);
                if ($c !== $page->content) {
                    DB::table('pages')->where('id', $page->id)->update(['content' => $c, 'updated_at' => now()]);
                }
            }
        }
    }

    public function down(): void
    {
        // Pengaturan yang dihapus tidak dikembalikan.
    }
};

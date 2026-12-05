<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\AboutSales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSalesController extends Controller
{
    public function edit()
    {
        return view('admin.about-sales.edit', ['about' => AboutSales::get()]);
    }

    public function update(Request $r)
    {
        $r->validate([
            'about.name'     => 'required|string|max:100',
            'about.headline' => 'required|string|max:150',
            'photo'          => 'nullable|mimes:jpg,jpeg,png,webp|max:5120',
        ], [], ['about.name' => 'Nama', 'about.headline' => 'Judul', 'photo' => 'Foto profil']);

        $current = AboutSales::get();
        $input = array_map(fn ($v) => mb_substr(trim((string) $v), 0, 3000), $r->input('about', []));
        $data = array_replace($current, array_intersect_key($input, AboutSales::defaults()));

        // Foto profil: ganti, hapus, atau biarkan
        $old = $current['photo'] ?? null;
        if ($r->hasFile('photo')) {
            if ($old) Storage::disk('public')->delete($old);
            $data['photo'] = $r->file('photo')->store('about', 'public');
        } elseif ($r->boolean('remove_photo') && $old) {
            Storage::disk('public')->delete($old);
            $data['photo'] = null;
        } else {
            $data['photo'] = $old;
        }

        Setting::updateOrCreate(['key' => 'about_sales'], ['value' => json_encode($data, JSON_UNESCAPED_UNICODE)]);

        return redirect()->route('admin.about-sales.edit')->with('ok', 'Halaman Tentang Sales Counter berhasil disimpan.');
    }
}

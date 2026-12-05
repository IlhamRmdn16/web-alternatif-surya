@extends('admin.layout')
@section('title', 'Tentang Sales Counter')
@section('actions')<a href="{{ route('about.sales') }}" target="_blank" class="text-sm font-bold text-honda">Lihat halaman</a>@endsection
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.about-sales.update') }}" class="max-w-4xl space-y-6">
    @csrf @method('PUT')

    <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900">Isi awal adalah <b>contoh</b>, silakan sesuaikan dengan profil Rian. Foto tambahan (kegiatan, serah terima motor, dll.) diatur di menu <a href="{{ route('admin.galeri-sales.index') }}" class="font-bold underline">Galeri Sales Counter</a>.</p>

    <div class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">1. Profil</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('admin.about.field', ['path' => 'name', 'label' => 'Nama'])
            @include('admin.about.field', ['path' => 'role', 'label' => 'Jabatan'])
        </div>
        @include('admin.about.field', ['path' => 'eyebrow', 'label' => 'Teks kecil di atas judul'])
        @include('admin.about.field', ['path' => 'headline', 'label' => 'Judul utama'])
        @include('admin.about.field', ['path' => 'intro', 'label' => 'Kalimat pengantar (di bawah judul)', 'type' => 'textarea', 'rows' => 3])
        @include('admin.about.field', ['path' => 'cta', 'label' => 'Tulisan tombol WhatsApp'])
        <div>
            <p class="text-sm font-semibold">Foto profil (tampil di samping isi perkenalan, bukan di bagian atas halaman)</p>
            @if(! empty($about['photo']))
                <img src="{{ asset('storage/'.$about['photo']) }}" class="mt-2 h-28 rounded-xl object-cover" alt="">
                <label class="mt-2 flex items-center gap-2 text-sm font-semibold text-red-600"><input type="checkbox" name="remove_photo" value="1"> Hapus foto ini</label>
            @endif
            <input type="file" name="photo" accept="image/*" class="mt-2 block w-full text-sm">
            <p class="mt-1 text-xs text-zinc-500">Disarankan rasio 4:5 atau persegi, boleh webp. Pilih file baru untuk mengganti foto lama.</p>
        </div>
    </div>

    <div class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">2. Perkenalan</h2>
        @include('admin.about.field', ['path' => 'bio', 'label' => 'Isi perkenalan (pisahkan paragraf dengan satu baris kosong)', 'type' => 'textarea', 'rows' => 8])
        @include('admin.about.field', ['path' => 'highlights', 'label' => 'Poin layanan (satu poin per baris; kosongkan untuk menyembunyikan)', 'type' => 'textarea', 'rows' => 5])
    </div>

    <div class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">3. SEO</h2>
        @include('admin.about.field', ['path' => 'seo_title', 'label' => 'SEO title (maks. ±60 karakter)'])
        @include('admin.about.field', ['path' => 'seo_description', 'label' => 'SEO description (maks. ±160 karakter)', 'type' => 'textarea', 'rows' => 2])
    </div>

    <p class="text-xs text-zinc-500">Nomor WhatsApp Rian ({{ \App\Support\Helpers::SALES_DISPLAY }}) tidak diubah dari sini, karena dipakai di seluruh website. Untuk menggantinya, ubah <code>SALES_PHONE</code> di <code>app/Support/Helpers.php</code>.</p>

    <button class="rounded-xl bg-honda px-8 py-3 text-sm font-bold text-white hover:bg-honda-dark">Simpan</button>
</form>
@endsection

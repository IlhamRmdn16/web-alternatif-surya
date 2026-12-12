<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photo;

/** Dasar pengelola foto per kelompok (testimoni / galeri dealer / galeri sales). */
abstract class PhotoController extends CrudController
{
    abstract protected function group(): string;

    /** @return array{title:string, route:string, hint:string} */
    abstract protected function meta(): array;

    protected function cfg(): array
    {
        $g = $this->group();
        $m = $this->meta();

        return [
            'model' => Photo::class, 'title' => $m['title'], 'route' => $m['route'], 'dir' => 'photos/'.$g,
            'order' => ['sort', 'id'],
            'scope' => fn ($q) => $q->where('group', $g),
            'defaults' => ['group' => $g],
            'columns' => ['path', 'caption', 'sort', 'is_active'],
            'fields' => [
                'path'      => ['label' => $m['hint'], 'type' => 'image', 'rules' => 'required|mimes:jpg,jpeg,png,webp|max:5120'],
                'caption'   => ['label' => 'Keterangan (opsional; dipakai juga sebagai teks alternatif gambar)', 'rules' => 'nullable|string|max:150'],
                'sort'      => ['label' => 'Urutan tampil (angka kecil tampil lebih dulu)', 'type' => 'number', 'rules' => 'nullable|integer|min:0'],
                'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'rules' => 'boolean'],
            ],
        ];
    }
}

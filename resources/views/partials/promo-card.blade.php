{{-- Param: $p (promo). Ukuran & susunan SAMA dengan kartu motor (partials/series-card) dan kartu berita (partials/post-card). --}}
<a href="{{ route('promos.show', $p) }}" class="group flex h-full w-full flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white transition hover:border-honda hover:shadow-lg">
    <div class="relative aspect-square bg-zinc-50">
        <span class="absolute left-3 top-3 z-10 rounded-full bg-honda px-2.5 py-1 text-xs font-semibold text-white">Promo</span>
        @if($p->image)
            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-xs text-zinc-400">Foto belum tersedia</div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs text-zinc-500">{{ $p->end_date ? 'Berlaku hingga '.$p->end_date->translatedFormat('d F Y') : 'Promo berjalan' }}</p>
        <h3 class="mt-0.5 line-clamp-2 text-sm font-bold leading-snug text-zinc-900 group-hover:text-honda">{{ $p->title }}</h3>
        <span class="mt-auto block pt-4"><span class="block rounded-xl bg-zinc-900 py-2.5 text-center text-sm font-semibold text-white transition group-hover:bg-honda">Lihat detail promo</span></span>
    </div>
</a>

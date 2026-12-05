{{-- Param: $photos (koleksi Photo), $alt (teks alternatif dasar). Klik foto untuk memperbesar. --}}
@if($photos->isNotEmpty())
<div x-data="{ i: null, items: {{ Js::from($photos->map(fn ($p) => ['src' => asset('storage/'.$p->path), 'cap' => $p->caption])->values()) }} }"
     @keydown.escape.window="i = null" @keydown.arrow-right.window="if (i !== null) i = (i + 1) % items.length" @keydown.arrow-left.window="if (i !== null) i = (i - 1 + items.length) % items.length">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 md:gap-5">
        @foreach($photos as $k => $p)
            <button type="button" @click="i = {{ $k }}" class="group overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 text-left">
                <img src="{{ asset('storage/'.$p->path) }}" alt="{{ $p->caption ?: $alt }}" loading="lazy" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105">
            </button>
        @endforeach
    </div>
    <div x-show="i !== null" x-cloak @click.self="i = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" role="dialog" aria-modal="true">
        <button type="button" @click="i = null" class="absolute right-4 top-4 rounded-full bg-white/10 px-3 py-1.5 text-sm font-bold text-white hover:bg-white/20" aria-label="Tutup">Tutup &times;</button>
        <figure class="max-h-full max-w-3xl">
            <img :src="i !== null ? items[i].src : ''" :alt="i !== null ? (items[i].cap || {{ Js::from($alt) }}) : ''" class="max-h-[80vh] w-auto rounded-xl object-contain">
            <figcaption x-show="i !== null && items[i].cap" x-text="i !== null ? items[i].cap : ''" class="mt-3 text-center text-sm text-white/90"></figcaption>
        </figure>
    </div>
</div>
@endif

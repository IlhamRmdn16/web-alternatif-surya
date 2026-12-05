@extends('layouts.frontend')

@section('title', $settings['seo_home_title'] ?? 'Dealer Motor Honda Garut Resmi | DealerMotorHondaGarut.id')
@section('meta_description', $settings['seo_home_description'] ?? '')

@section('content')

{{-- Hero: banner bergerak otomatis (latar), teks statis di depannya.
     Ukuran: mobile rasio 5:4, desktop 1240x520 (maks. lebar 1240px, di tengah).
     Ringan: slide pertama dimuat prioritas, sisanya lazy; versi mobile (WebP 750px) dipakai bila tersedia.
     Jelas: gradasi gelap hanya di sisi tulisan (bawah di mobile, kiri di desktop). --}}
<div class="md:px-4 md:pt-6">
<section class="relative isolate mx-auto aspect-[5/4] w-full overflow-hidden bg-zinc-900 md:aspect-[1240/520] md:max-w-[1240px] md:rounded-2xl" aria-label="Banner utama">
    {{-- Pembungkus absolut: class .swiper (CSS Swiper) memaksa position:relative sehingga
         tidak boleh dipasang bersamaan dengan "absolute" pada elemen yang sama --}}
    <div class="absolute inset-0 z-0">
        @if($banners->isNotEmpty())
            <div class="swiper hero-swiper h-full w-full">
                <div class="swiper-wrapper">
                    @foreach($banners as $b)
                        <div class="swiper-slide !h-full">
                            @if($b->link)<a href="{{ $b->link }}" class="block h-full w-full">@endif
                                <picture>
                                    @if($m = \App\Support\BannerImage::mobileUrl($b->image))
                                        <source media="(max-width: 767px)" srcset="{{ $m }}">
                                    @endif
                                    <img src="{{ asset('storage/'.$b->image) }}" alt="{{ $b->title ?: 'Promo Motor Honda Garut' }}"
                                         class="h-full w-full object-cover" width="1240" height="520" decoding="async"
                                         @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                </picture>
                            @if($b->link)</a>@endif
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        @else
            <div class="h-full w-full bg-gradient-to-br from-zinc-900 via-zinc-800 to-red-900"></div>
        @endif
    </div>

    {{-- Gradasi tipis: banner tetap jelas, hanya area tulisan yang digelapkan --}}
    <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-black/80 via-black/15 to-transparent md:bg-gradient-to-r md:from-black/70 md:via-black/25 md:to-transparent"></div>

    {{-- Teks statis (tidak ikut bergerak), tepat di depan banner --}}
    <div class="pointer-events-none absolute inset-0 z-20 flex items-end px-5 pb-9 md:items-center md:px-12 md:pb-0">
        <div class="max-w-full md:max-w-md lg:max-w-xl">
            <h1 class="text-xl font-extrabold leading-tight tracking-tight text-white drop-shadow sm:text-2xl md:text-3xl">{{ $settings['home_h1'] ?? 'Dealer Motor Honda Garut Resmi' }}</h1>
            <div class="mt-2 h-1 w-10 rounded bg-honda md:mt-3 md:w-16"></div>
            <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-white/90 drop-shadow sm:text-sm md:mt-3 md:line-clamp-none">{{ $settings['home_intro'] ?? '' }}</p>
        </div>
    </div>
</section>
</div>

{{-- Katalog per jenis --}}
@php($tabs = $categories->filter(fn ($c) => $c->homeSeries->isNotEmpty())->values())
@if($tabs->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12" x-data="{ tab: '{{ $tabs->first()->slug }}' }">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Motor Honda Pilihan</h2>
            <p class="mt-1 text-sm text-zinc-500">Pilih jenis motor, lalu lihat tipe, harga OTR, dan diskon pembelian cash.</p>
        </div>
        <a href="{{ route('pricelist') }}" class="text-sm font-bold text-honda hover:text-zinc-900">Lihat semua daftar harga</a>
    </div>

    <div class="no-scrollbar mt-6 flex gap-2 overflow-x-auto border-b border-zinc-200" role="tablist">
        @foreach($tabs as $c)
            <button role="tab" @click="tab = '{{ $c->slug }}'" :aria-selected="tab === '{{ $c->slug }}'"
                    :class="tab === '{{ $c->slug }}' ? 'border-honda text-honda' : 'border-transparent text-zinc-500 hover:text-zinc-800'"
                    class="-mb-px whitespace-nowrap border-b-2 px-5 py-3 text-sm font-bold transition">{{ $c->name }}</button>
        @endforeach
    </div>

    @foreach($tabs as $c)
        <div x-show="tab === '{{ $c->slug }}'" @if(! $loop->first) x-cloak @endif role="tabpanel">
            {{-- HP: semua motor ditampilkan, geser ke kanan untuk melihat yang lain. Desktop: 4 kolom. --}}
            <p class="mt-3 text-xs text-zinc-400 md:hidden">Geser ke kanan untuk melihat motor lainnya &rarr;</p>
            <div class="no-scrollbar -mx-4 mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-pl-4 px-4 pb-2 md:mx-0 md:mt-6 md:grid md:grid-cols-4 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
                @foreach($c->homeSeries as $s)
                    <div class="w-[58%] shrink-0 snap-start sm:w-[40%] md:w-auto [&>a]:h-full">@include('partials.series-card')</div>
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('pricelist', ['jenis' => $c->slug]) }}" class="inline-block rounded-xl bg-honda px-8 py-3 text-sm font-bold text-white transition hover:bg-honda-dark">Lihat semua motor {{ $c->name }}</a>
            </div>
        </div>
    @endforeach
</section>
@endif

{{-- Promo --}}
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <div class="flex items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Promo Motor Honda Garut</h2>
            <p class="mt-1 text-sm text-zinc-500">Penawaran terbatas dari dealer.</p>
        </div>
        @if($promos->isNotEmpty())<a href="{{ route('promos.index') }}" class="text-sm font-bold text-honda hover:text-zinc-900">Semua promo</a>@endif
    </div>
    @if($promos->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500">Belum ada promo aktif. Hubungi kami via WhatsApp untuk info penawaran terbaru.</div>
    @else
        {{-- Susunan SAMA dengan Berita dan Tips: HP/tablet bisa digeser, desktop 4 kartu sebaris --}}
        <p class="mt-3 text-xs text-zinc-400 md:hidden">Geser ke kanan untuk melihat promo lainnya &rarr;</p>
        <div class="no-scrollbar -mx-4 mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-pl-4 px-4 pb-2 md:mx-0 md:mt-6 md:grid md:grid-cols-4 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
            @foreach($promos as $p)
                <div class="w-[58%] shrink-0 snap-start sm:w-[40%] md:w-auto [&>a]:h-full">@include('partials.promo-card')</div>
            @endforeach
        </div>
    @endif
</section>

{{-- Testimoni konsumen untuk Rian: angka kepercayaan + 4 foto (HP: 2 foto) + tautan ke halaman Tentang Rian --}}
@php($tCount = trim((string) ($settings['testimonial_count'] ?? '')) ?: '5.000')
@php($tText = trim((string) ($settings['testimonial_text'] ?? '')) ?: 'Testimoni konsumen untuk '.\App\Support\Helpers::SALES_NAME.', '.\App\Support\Helpers::SALES_LABEL.'. Terima kasih atas kepercayaan Anda.')
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12" aria-labelledby="testimoni-judul">
    <div class="rounded-2xl bg-zinc-900 px-4 py-6 text-center text-white md:px-8 md:py-8">
        <p class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-300">
            <span aria-hidden="true">&#9733;</span> Sales Counter Terpercaya
        </p>
        <h2 id="testimoni-judul" class="mx-auto mt-3 max-w-xl text-lg font-extrabold leading-tight md:text-xl">
            Lebih dari <span class="text-red-400">{{ $tCount }}</span> konsumen telah mempercayakan pembelian motor Honda mereka kepada {{ \App\Support\Helpers::SALES_NAME }}
        </h2>
        <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-zinc-300">{{ $tText }}</p>

        @if($testimonials->isNotEmpty())
            <div class="mx-auto mt-5 max-w-2xl" x-data="{ i: null, items: {{ Js::from($testimonials->map(fn ($t) => ['src' => asset('storage/'.$t->path), 'cap' => $t->caption])->values()) }} }" @keydown.escape.window="i = null">
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach($testimonials as $k => $t)
                        <button type="button" @click="i = {{ $k }}" class="group overflow-hidden rounded-xl bg-white/5 ring-1 ring-white/10 {{ $k >= 2 ? 'hidden md:block' : '' }}" aria-label="Perbesar testimoni {{ $k + 1 }}">
                            <img src="{{ asset('storage/'.$t->path) }}" alt="{{ $t->caption ?: 'Testimoni konsumen untuk '.\App\Support\Helpers::SALES_NAME.', '.\App\Support\Helpers::SALES_LABEL }}" loading="lazy" class="aspect-[4/5] w-full object-cover transition duration-300 group-hover:scale-105">
                        </button>
                    @endforeach
                </div>
                <a href="{{ route('about.sales') }}#testimoni" class="mt-4 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-bold text-zinc-900 transition hover:bg-red-50">Lihat selengkapnya <span aria-hidden="true">&rarr;</span></a>
                <div x-show="i !== null" x-cloak @click.self="i = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 text-left" role="dialog" aria-modal="true">
                    <button type="button" @click="i = null" class="absolute right-4 top-4 rounded-full bg-white/10 px-3 py-1.5 text-sm font-bold text-white hover:bg-white/20" aria-label="Tutup">Tutup &times;</button>
                    <figure class="max-h-full max-w-xl">
                        <img :src="i !== null ? items[i].src : ''" alt="Testimoni konsumen untuk Rian" class="max-h-[80vh] w-auto rounded-xl object-contain">
                        <figcaption x-show="i !== null && items[i].cap" x-text="i !== null ? items[i].cap : ''" class="mt-3 text-center text-sm text-white/90"></figcaption>
                    </figure>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Berita dan Tips: paling bawah, setelah testimoni. Desktop 4 berita sebaris, HP 2 berita sebaris (lihat partials/home-news.blade.php) --}}
@include('partials.home-news')

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
        <div>
            <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Pertanyaan yang sering diajukan</h2>
            <div class="mt-6 space-y-3" x-data="{ open: null }">
                @foreach($faqs as $i => $f)
                    <div class="rounded-xl border border-zinc-200">
                        <button class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-bold text-zinc-900" @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}">
                            {{ $f->question }}
                            <span class="text-lg text-honda" x-text="open === {{ $i }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="open === {{ $i }}" x-cloak class="whitespace-pre-line px-5 pb-5 text-sm leading-relaxed text-zinc-600">{{ $f->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Gambar statis (hanya desktop). Letakkan file di public/images/faq.webp --}}
        <div class="hidden lg:block">
            <img src="{{ asset('images/faq.webp') }}" alt="Ilustrasi tanya jawab seputar beli motor Honda di Garut" loading="lazy" onerror="this.parentElement.remove()" class="mx-auto h-auto w-full max-w-md">
        </div>
    </div>
</section>
@endif

@endsection

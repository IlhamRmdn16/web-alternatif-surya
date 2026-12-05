@extends('layouts.frontend')

@php
    $name = $about['name']; $photo = ! empty($about['photo']) ? asset('storage/'.$about['photo']) : null;
    $paras = array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $about['bio'])));
    $points = array_filter(array_map('trim', preg_split('/\R/', (string) $about['highlights'])));
    $waDisplay = \App\Support\Helpers::salesDisplay();
@endphp

@section('title', ($about['seo_title'] ?: 'Tentang Sales Counter').' | Dealer Motor Honda Garut')
@section('meta_description', $about['seo_description'])
@section('og_image', $photo)

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'ProfilePage',
    'name' => 'Tentang Sales Counter - '.$name,
    'url' => route('about.sales'),
    'mainEntity' => [
        '@type' => 'Person', 'name' => $name, 'jobTitle' => $about['role'], 'image' => $photo,
        'worksFor' => ['@type' => 'AutoDealer', 'name' => 'Dealer Motor Honda Garut - CV. Surya Wijaya Sejahtera'],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-zinc-900 text-white">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_85%_15%,rgba(214,0,28,0.35),transparent_55%)]"></div>
    <div class="pointer-events-none absolute -right-28 -top-28 -z-10 h-96 w-96 rounded-full border border-white/10"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 pb-14 pt-12 md:pb-20 md:pt-16 {{ $photo ? 'lg:grid-cols-2' : '' }}">
        <div>
            <nav class="text-xs text-zinc-400" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a> / <span class="text-zinc-200">Tentang Sales Counter</span>
            </nav>
            <p class="mt-5 flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300"><span class="h-px w-8 bg-amber-300/70"></span>{{ $about['eyebrow'] }}</p>
            <h1 class="mt-4 text-2xl font-extrabold leading-[1.15] tracking-tight sm:text-3xl lg:text-4xl">{{ $about['headline'] }}</h1>
            <p class="mt-2 text-sm font-bold text-red-400">{{ $about['role'] }}</p>
            <p class="mt-5 max-w-xl text-sm leading-relaxed text-zinc-300">{{ $about['intro'] }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <button type="button" x-data @click="$dispatch('open-wa')" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-green-600">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="{{ 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z' }}"/></svg>
                    {{ $about['cta'] }}
                </button>
                <span class="text-sm font-semibold text-zinc-300">{{ $waDisplay }}</span>
            </div>
        </div>

        @if($photo)
            <div class="mx-auto w-full max-w-sm lg:max-w-md">
                <div class="rotate-2 rounded-3xl border border-white/20 bg-white/10 p-2 shadow-2xl backdrop-blur">
                    <img src="{{ $photo }}" alt="{{ $name }} - {{ $about['role'] }}" fetchpriority="high" class="aspect-[4/5] w-full rounded-2xl object-cover">
                </div>
            </div>
        @endif
    </div>
</section>

{{-- PERKENALAN --}}
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <div class="grid gap-8 lg:grid-cols-5 lg:gap-12">
        <div class="lg:col-span-3">
            <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.2em] text-honda"><span class="h-px w-8 bg-honda/60"></span>Perkenalan</p>
            <h2 class="mt-3 text-xl font-extrabold leading-tight tracking-tight text-zinc-900 md:text-2xl">Tentang {{ $name }}</h2>
            <div class="mt-5 space-y-4 text-sm leading-relaxed text-zinc-600">
                @foreach($paras as $p)<p>{{ $p }}</p>@endforeach
            </div>
        </div>
        @if(count($points))
            <div class="rounded-3xl bg-zinc-50 p-6 md:p-8 lg:col-span-2">
                <h3 class="text-base font-bold text-zinc-900">Yang bisa saya bantu</h3>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-zinc-600">
                    @foreach($points as $pt)
                        <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-honda text-[11px] font-bold text-white" aria-hidden="true">&#10003;</span><span>{{ $pt }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>

{{-- GALERI --}}
@if($photos->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.2em] text-honda"><span class="h-px w-8 bg-honda/60"></span>Galeri</p>
    <h2 class="mt-3 text-xl font-extrabold leading-tight tracking-tight text-zinc-900 md:text-2xl">Bersama {{ $name }}</h2>
    <div class="mt-6">@include('partials.photo-gallery', ['photos' => $photos, 'alt' => $name.' - Sales Counter Surya Wijaya'])</div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-bold text-honda hover:text-zinc-900">Kenali juga dealer kami: Tentang Dealer <span aria-hidden="true">&rarr;</span></a>
</section>
@endsection

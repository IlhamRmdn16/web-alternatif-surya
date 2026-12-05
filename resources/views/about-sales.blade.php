@extends('layouts.frontend')

@php
    $name = $about['name']; $photo = ! empty($about['photo']) ? asset('storage/'.$about['photo']) : null;
    $paras = array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $about['bio'])));
    $points = array_filter(array_map('trim', preg_split('/\R/', (string) $about['highlights'])));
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
{{-- Judul sederhana (tanpa foto) --}}
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <nav class="text-xs text-zinc-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-honda">Beranda</a> / <span class="text-zinc-800">Tentang Sales Counter</span>
    </nav>
    <h1 class="mt-4 text-xl font-extrabold text-zinc-900 md:text-2xl">{{ $about['headline'] }}</h1>
    <div class="mt-3 h-1 w-14 rounded bg-honda"></div>
    <p class="mt-4 text-sm font-bold text-honda">{{ $about['role'] }}</p>
    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-600">{{ $about['intro'] }}</p>
</section>

{{-- ISI: foto di samping perkenalan --}}
<section class="mx-auto max-w-7xl px-4 pt-8 md:pt-10">
    <div class="grid items-start gap-8 {{ $photo ? 'md:grid-cols-5 lg:gap-12' : '' }}">
        @if($photo)
            <img src="{{ $photo }}" alt="{{ $name }} - {{ $about['role'] }}" class="mx-auto aspect-[4/5] w-full max-w-sm rounded-3xl object-cover shadow-lg md:col-span-2 md:max-w-none">
        @endif
        <div class="{{ $photo ? 'md:col-span-3' : '' }}">
            <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Tentang {{ $name }}</h2>
            <div class="mt-4 space-y-4 text-sm leading-relaxed text-zinc-600">
                @foreach($paras as $p)<p>{{ $p }}</p>@endforeach
            </div>

            @if(count($points))
                <ul class="mt-6 space-y-3 text-sm leading-relaxed text-zinc-700">
                    @foreach($points as $pt)
                        <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-honda text-xs font-bold text-white" aria-hidden="true">&#10003;</span><span>{{ $pt }}</span></li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <button type="button" x-data @click="$dispatch('open-wa')" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-green-600">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    {{ $about['cta'] }}
                </button>
                <span class="text-sm font-semibold text-zinc-600">{{ \App\Support\Helpers::salesDisplay() }}</span>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONI konsumen untuk Rian (maks. 8 foto; diatur di Admin > Testimoni Rian) --}}
@if($testimonials->isNotEmpty())
<section id="testimoni" class="mx-auto max-w-7xl scroll-mt-24 px-4 pt-10 md:pt-12">
    <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Testimoni Konsumen untuk {{ $name }}</h2>
    <p class="mt-1 text-sm text-zinc-500">Cerita konsumen yang sudah dibantu {{ $name }} memilih motor Honda.</p>
    <div class="mt-5">@include('partials.photo-gallery', ['photos' => $testimonials, 'alt' => 'Testimoni konsumen untuk '.$name.', '.$about['role']])</div>
</section>
@endif

{{-- GALERI (foto tambahan, diatur di Admin > Galeri Sales Counter) --}}
@if($photos->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Galeri</h2>
    <div class="mt-5">@include('partials.photo-gallery', ['photos' => $photos, 'alt' => $name.' - Sales Counter Surya Wijaya'])</div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-bold text-honda hover:text-zinc-900">Kenali juga dealer kami: Tentang Dealer <span aria-hidden="true">&rarr;</span></a>
</section>
@endsection

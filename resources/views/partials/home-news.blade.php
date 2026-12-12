{{-- Berita dan Tips di beranda. HP/tablet: semua berita bisa digeser ke kanan. Desktop: 4 berita sebaris. --}}
@if($posts->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-10 md:pt-12">
    <div class="flex items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-zinc-900 md:text-xl">Berita dan Tips</h2>
            <p class="mt-1 text-sm text-zinc-500">Informasi dan panduan seputar motor Honda.</p>
        </div>
        <a href="{{ route('news.index') }}" class="shrink-0 text-sm font-bold text-honda hover:text-zinc-900">Semua berita</a>
    </div>

    <p class="mt-3 text-xs text-zinc-400 md:hidden">Geser ke kanan untuk melihat berita lainnya &rarr;</p>
    <div class="no-scrollbar -mx-4 mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-pl-4 px-4 pb-2 md:mx-0 md:mt-6 md:grid md:grid-cols-4 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
        @foreach($posts as $post)
            <div class="w-[58%] shrink-0 snap-start sm:w-[40%] md:w-auto [&>a]:h-full">@include('partials.post-card')</div>
        @endforeach
    </div>
</section>
@endif

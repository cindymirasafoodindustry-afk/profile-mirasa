@props(['products'])

<section id="products" class="py-24 lg:py-32 bg-white px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <h3 class="text-4xl md:text-5xl font-black font-display text-slate-900 tracking-tighter uppercase italic">
                @translate('Produk Kami')
            </h3>
            <a href="{{ route('katalog', ['lang' => request('lang', 'ID')]) }}"
                class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 hover:text-brand-red transition-colors">
                @translate('Lihat Semua Katalog') <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
            @forelse ($products as $product)
                <a href="{{ route('produk.show', ['slug' => $product->slug, 'lang' => request('lang', 'ID')]) }}"
                    class="group block">
                    <div class="aspect-[4/5] rounded-[2rem] overflow-hidden bg-slate-50 border border-slate-100 mb-4">
                        @if ($product->foto)
                            <img src="{{ Str::startsWith($product->foto, 'http') ? $product->foto : asset('storage/' . $product->foto) }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                    </div>
                    <h4 class="text-lg font-black text-slate-900 uppercase tracking-tight group-hover:text-brand-red">
                        {{ $product->nama_produk }}
                    </h4>
                    <p class="text-sm text-slate-500">@translate('Rasa:') {{ $product->rasa ?? 'Original' }}</p>
                </a>
            @empty
                <p class="col-span-full text-center text-slate-500 py-12">@translate('Belum ada produk saat ini.')</p>
            @endforelse
        </div>
    </div>
</section>

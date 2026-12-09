<section id="home" class="relative pt-24 pb-16 lg:pt-40 lg:pb-32 hero-pattern overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-50/50 rounded-full blur-3xl -z-10"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-orange-50/50 rounded-full blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">

        <div class="relative max-w-md mx-auto order-1 lg:order-2">
            <div
                class="absolute -bottom-4 -right-4 z-30 bg-white px-5 py-3 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-bmb-orange/10 rounded-full flex items-center justify-center text-bmb-orange">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
                <span class="text-sm font-bold text-slate-800 uppercase tracking-tight">@translate('Pilihan Utama Ekspor')</span>
            </div>

            <div class="relative z-10 bg-white p-3 rounded-[3rem] shadow-2xl border border-slate-50">
                <div class="relative bg-slate-100 aspect-[4/5] rounded-[2.5rem] overflow-hidden">
                    <img src="{{ asset('assets/foto/bahtera-profile.webp') }}" alt="Singkong Artisan Premium"
                        class="w-full h-full object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
                </div>
            </div>

            <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-bmb-blue/5 rounded-full -z-10"></div>
        </div>

        <div class="z-10 text-center lg:text-left order-2 lg:order-1">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 bg-bmb-blue/5 rounded-full mb-6 border border-bmb-blue/10">
                <span class="text-bmb-blue font-bold text-[11px] uppercase tracking-[0.2em]">@translate('Camilan Autentik Indonesia')</span>
            </div>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 leading-tight mb-6 tracking-tight">
                @translate('Standar Baru') <br>
                <span class="text-bmb-orange">@translate('Camilan Tradisional.')</span>
            </h1>

            <p class="text-lg text-slate-600 mb-10 leading-relaxed max-w-xl mx-auto lg:mx-0">
                @translate('Menghadirkan cita rasa asli melalui kurasi umbi pilihan dan teknik pengolahan modern oleh')
                <span class="font-bold text-slate-900 border-b-2 border-bmb-orange/30">PT Mirasa Food
                    Industri</span>.
            </p>

            <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                <a href="#products"
                    class="bg-bmb-blue text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-blue-800 transition-colors shadow-lg shadow-blue-900/10 text-center">
                    @translate('Lihat Produk')
                </a>
                <a href="#contact"
                    class="bg-white border-2 border-slate-200 text-slate-700 px-10 py-4 rounded-xl font-bold text-lg hover:bg-slate-50 transition-colors text-center">
                    @translate('Hubungi Kami')
                </a>
            </div>

            <div class="mt-12 flex items-center justify-center lg:justify-start gap-6 text-slate-400">
                <div class="flex flex-col items-center lg:items-start">
                    <span class="text-slate-900 font-bold text-sm">@translate('Kualitas')</span>
                    <span class="text-[10px] uppercase tracking-widest font-medium">Premium</span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="flex flex-col items-center lg:items-start">
                    <span class="text-slate-900 font-bold text-sm">@translate('Bahan')</span>
                    <span class="text-[10px] uppercase tracking-widest font-medium">@translate('Alami')</span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="flex flex-col items-center lg:items-start">
                    <span class="text-slate-900 font-bold text-sm">@translate('Pengiriman')</span>
                    <span class="text-[10px] uppercase tracking-widest font-medium">Global</span>
                </div>
            </div>
        </div>

    </div>
</section>

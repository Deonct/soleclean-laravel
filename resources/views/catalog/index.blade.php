<x-app-layout title="Katalog Layanan">
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-slate-900 via-teal-900 to-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-teal-500/20 px-3 py-1 text-xs font-semibold text-teal-200 ring-1 ring-inset ring-teal-400/30">
                    Booking Online Cuci &amp; Perawatan Sepatu
                </span>
                <h1 class="mt-4 text-3xl sm:text-5xl font-bold tracking-tight">
                    Sepatu Bersih Maksimal, Jadwal Fleksibel Tanpa Antre
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                    Pilih layanan perawatan sepatu sesuai bahan, tentukan teknisi berpengalaman dan jam kedatangan Anda, lalu pantau status pengerjaan secara langsung.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#katalog" class="inline-flex items-center rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-400 transition">
                        Pilih Layanan Sekarang
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                            Buat Akun Pelanggan
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-flash-messages />

        <!-- Search & Category Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('catalog.index', request()->only('search')) }}"
                   class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition {{ !request('category') ? 'bg-teal-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
                    Semua Layanan
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['category' => $category->slug, 'search' => request('search')])) }}"
                       class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-medium transition {{ request('category') === $category->slug ? 'bg-teal-600 text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
                        <span>{{ $category->name }}</span>
                        <span class="text-xs opacity-75">({{ $category->services_count }})</span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" class="flex gap-2 w-full lg:w-80">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari layanan cuci sepatu..."
                       class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Services Grid -->
        @if ($services->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-gray-600 font-medium">Layanan yang Anda cari belum ditemukan.</p>
                <a href="{{ route('catalog.index') }}" class="mt-3 inline-block text-sm font-semibold text-teal-600 hover:text-teal-700">
                    Reset filter pencarian
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $service)
                    <div class="group flex flex-col overflow-hidden rounded-2xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition">
                        <div class="aspect-[16/10] bg-gradient-to-br from-teal-50 to-slate-100 relative overflow-hidden">
                            @if ($service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-teal-700/40">
                                    <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                    </svg>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-teal-700 shadow-sm">
                                {{ $service->category->name }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-lg font-bold text-gray-900 group-hover:text-teal-700 transition">
                                    {{ $service->name }}
                                </h2>
                                @if ($service->reviews_count > 0)
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700 shrink-0">
                                        ★ {{ number_format((float) $service->reviews_avg_rating, 1) }}
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-sm text-gray-600 line-clamp-2 flex-1">
                                {{ $service->description }}
                            </p>

                            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-bold text-teal-700">{{ $service->formattedPrice() }}</p>
                                    <p class="text-xs text-gray-500">Estimasi {{ $service->duration_minutes }} menit</p>
                                </div>
                                <a href="{{ route('catalog.show', $service) }}"
                                   class="inline-flex items-center rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                                    Pilih Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $services->links() }}
            </div>
        @endif

        <!-- Technicians Section -->
        @if ($technicians->isNotEmpty())
            <section class="mt-16">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Tim Teknisi Sepatu Kami</h2>
                    <p class="text-sm text-gray-600 mt-1">Pilih teknisi sesuai spesialisasi bahan sepatu Anda saat melakukan booking.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($technicians as $technician)
                        <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm flex items-center gap-4">
                            @if ($technician->photoUrl())
                                <img src="{{ $technician->photoUrl() }}" alt="{{ $technician->name }}" class="h-14 w-14 rounded-full object-cover shrink-0">
                            @else
                                <div class="h-14 w-14 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg shrink-0">
                                    {{ strtoupper(substr($technician->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $technician->name }}</h3>
                                <p class="text-xs text-gray-500 line-clamp-2 mt-0.5">{{ $technician->specialty }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Latest Reviews Section -->
        @if ($latestReviews->isNotEmpty())
            <section class="mt-16">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Ulasan Pelanggan</h2>
                    <p class="text-sm text-gray-600 mt-1">Pengalaman nyata pelanggan setelah menggunakan layanan SoleClean.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($latestReviews as $review)
                        <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-full">
                                        {{ $review->service->name }}
                                    </span>
                                    <span class="text-sm font-semibold text-amber-500">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                    </span>
                                </div>
                                <p class="mt-3 text-sm text-gray-700 italic">"{{ $review->comment ?: 'Layanan sangat memuaskan.' }}"</p>
                            </div>
                            <p class="mt-4 text-xs font-medium text-gray-500">
                                &mdash; {{ $review->user->name }} &bull; {{ $review->created_at->format('d M Y') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>

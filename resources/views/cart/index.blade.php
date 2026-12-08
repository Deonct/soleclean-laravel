<x-app-layout title="Keranjang Booking">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Keranjang Booking</h1>
                <p class="text-sm text-gray-500 mt-0.5">Periksa jadwal dan layanan cuci sepatu sebelum melanjutkan ke pembayaran.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                + Tambah Layanan Lain
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        @if ($cartItems->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-gray-300 p-12 text-center">
                <p class="text-lg font-semibold text-gray-800">Keranjang booking Anda masih kosong</p>
                <p class="text-sm text-gray-500 mt-1">Pilih layanan perawatan sepatu dan tentukan jadwal teknisi terlebih dahulu.</p>
                <a href="{{ route('catalog.index') }}"
                   class="mt-5 inline-flex items-center rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Jelajahi Katalog Layanan
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                                        {{ $item->service->category->name }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $item->service->duration_minutes }} menit</span>
                                </div>
                                <h2 class="text-lg font-bold text-gray-900">{{ $item->service->name }}</h2>
                                <div class="text-sm text-gray-600 space-y-0.5">
                                    <p>Teknisi: <span class="font-medium text-gray-900">{{ $item->technician->name }}</span></p>
                                    <p>Jadwal: <span class="font-medium text-gray-900">{{ $item->booking_date->format('d M Y') }} &bull; Jam {{ $item->booking_time }} WIB</span></p>
                                    @if ($item->shoe_brand)
                                        <p>Sepatu: <span class="font-medium text-gray-900">{{ $item->shoe_brand }}</span></p>
                                    @endif
                                    @if ($item->notes)
                                        <p class="text-xs text-gray-500 italic">Catatan: "{{ $item->notes }}"</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                                <p class="text-lg font-bold text-teal-700">{{ $item->service->formattedPrice() }}</p>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900">Ringkasan Biaya</h2>
                        <div class="mt-4 space-y-2 text-sm border-b border-gray-100 pb-4">
                            <div class="flex justify-between text-gray-600">
                                <span>Jumlah Layanan</span>
                                <span class="font-medium text-gray-900">{{ $cartItems->count() }} item</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Biaya Admin</span>
                                <span class="font-medium text-emerald-600">Gratis</span>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="font-semibold text-gray-900">Total Pembayaran</span>
                            <span class="text-xl font-bold text-teal-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}"
                           class="mt-6 block w-full text-center rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 transition">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>

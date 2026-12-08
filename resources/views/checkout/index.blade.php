<x-app-layout title="Checkout & Pembayaran">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Checkout &amp; Pembayaran Transfer</h1>
        <p class="text-sm text-gray-500 mt-0.5">Selesaikan booking Anda dan unggah bukti transfer manual.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf

            <!-- Left: Payment Instructions & Upload -->
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900">Instruksi Transfer Bank</h2>
                    <p class="text-sm text-gray-600 mt-1">Silakan transfer sesuai nominal tagihan ke salah satu rekening berikut:</p>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl border border-teal-200 bg-teal-50/50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">Bank BCA</p>
                            <p class="mt-1 text-lg font-bold text-gray-900">1234 567 890</p>
                            <p class="text-xs text-gray-600">a.n. SoleClean Studio Indonesia</p>
                        </div>
                        <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">Bank Mandiri</p>
                            <p class="mt-1 text-lg font-bold text-gray-900">9870 0012 3456</p>
                            <p class="text-xs text-gray-600">a.n. SoleClean Studio Indonesia</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Unggah Bukti Transfer (Opsional Sekarang)</h2>
                        <p class="text-sm text-gray-500 mt-0.5">Anda dapat mengunggah bukti transfer sekarang atau menyusul melalui halaman Riwayat Booking.</p>
                    </div>

                    <div>
                        <x-input-label for="payment_proof" value="Foto / Screenshot Bukti Transfer (JPG, PNG, WEBP maks. 2MB)" />
                        <input id="payment_proof" type="file" name="payment_proof" accept="image/*"
                               class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                        <x-input-error :messages="$errors->get('payment_proof')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Catatan Tambahan untuk Admin / Kurir (Opsional)" />
                        <textarea id="notes" name="notes" rows="3"
                                  placeholder="Contoh: Sepatu akan diantar langsung ke workshop jam 09.00"
                                  class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900">Ringkasan Pesanan</h2>
                    <div class="mt-4 divide-y divide-gray-100">
                        @foreach ($cartItems as $item)
                            <div class="py-3 flex justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $item->service->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $item->technician->name }} &bull; {{ $item->booking_date->format('d M Y') }} ({{ $item->booking_time }})
                                    </p>
                                    @if ($item->shoe_brand)
                                        <p class="text-xs text-gray-500">Sepatu: {{ $item->shoe_brand }}</p>
                                    @endif
                                </div>
                                <span class="font-semibold text-gray-900 shrink-0">{{ $item->service->formattedPrice() }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Total Tagihan</span>
                        <span class="text-2xl font-bold text-teal-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit"
                            class="mt-6 w-full rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 transition">
                        Buat Pesanan Booking
                    </button>

                    <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-sm font-medium text-gray-500 hover:text-gray-700">
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>

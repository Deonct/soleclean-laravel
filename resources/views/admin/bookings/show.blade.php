@use('App\PaymentStatus')

<x-app-layout :title="'Kelola ' . $booking->booking_code">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                    &larr; Kembali ke Daftar Transaksi
                </a>
                <h1 class="mt-1 text-2xl font-bold text-gray-900 font-mono">{{ $booking->booking_code }}</h1>
            </div>
            <div class="flex gap-2">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $booking->payment_status->badgeClasses() }}">
                    {{ $booking->payment_status->label() }}
                </span>
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $booking->booking_status->badgeClasses() }}">
                    {{ $booking->booking_status->label() }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6">
                <!-- Customer Details -->
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Informasi Pelanggan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-500">Nama</p>
                            <p class="font-semibold text-gray-900">{{ $booking->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Email</p>
                            <p class="font-semibold text-gray-900">{{ $booking->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">No. WhatsApp / Telepon</p>
                            <p class="font-semibold text-gray-900">{{ $booking->user->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Total Tagihan</p>
                            <p class="font-bold text-teal-700">{{ $booking->formattedTotal() }}</p>
                        </div>
                    </div>
                    @if ($booking->notes)
                        <div class="mt-4 pt-3 border-t border-gray-100 text-sm">
                            <span class="font-semibold text-gray-700">Catatan Pelanggan:</span> {{ $booking->notes }}
                        </div>
                    @endif
                </div>

                <!-- Items -->
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Daftar Layanan &amp; Jadwal</h2>
                    <div class="divide-y divide-gray-100">
                        @foreach ($booking->items as $item)
                            <div class="py-3 first:pt-0 last:pb-0 flex justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $item->service->name }}</p>
                                    <p class="text-gray-600">Teknisi: {{ $item->technician->name }}</p>
                                    <p class="text-gray-600">Jadwal: {{ $item->booking_date->format('d M Y') }} &bull; {{ $item->booking_time }} WIB</p>
                                    @if ($item->shoe_brand)
                                        <p class="text-xs text-gray-500">Sepatu: {{ $item->shoe_brand }}</p>
                                    @endif
                                </div>
                                <span class="font-bold text-teal-700 shrink-0">{{ $item->formattedPrice() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Payment Verification & Status Management -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Payment Proof -->
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-gray-900">Verifikasi Pembayaran Manual</h2>

                    @if ($booking->paymentProofUrl())
                        <a href="{{ $booking->paymentProofUrl() }}" target="_blank" class="block overflow-hidden rounded-xl border border-gray-200">
                            <img src="{{ $booking->paymentProofUrl() }}" alt="Bukti Transfer" class="w-full max-h-72 object-contain bg-gray-50">
                        </a>

                        @if ($booking->payment_status !== PaymentStatus::Paid)
                            <form method="POST" action="{{ route('admin.bookings.verify-payment', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                                    ✓ Verifikasi &amp; Tandai Lunas
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}" class="space-y-2 pt-2 border-t border-gray-100">
                                @csrf
                                @method('PATCH')
                                <x-input-label for="payment_notes" value="Alasan Penolakan (Jika bukti tidak valid)" />
                                <input id="payment_notes" type="text" name="payment_notes" required placeholder="Contoh: Nominal transfer tidak sesuai"
                                       class="block w-full rounded-xl border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                <button type="submit" class="w-full rounded-xl border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    ✕ Tolak Bukti Pembayaran
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                                Lunas terverifikasi pada {{ $booking->paid_at?->format('d M Y, H:i') }}.
                            </p>
                        @endif
                    @else
                        <p class="text-sm text-gray-500 bg-gray-50 rounded-xl p-4">
                            Pelanggan belum mengunggah bukti transfer.
                        </p>
                    @endif
                </div>

                <!-- Update Booking Progress -->
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-gray-900">Ubah Status Pengerjaan</h2>
                    <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="booking_status" class="block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                            @foreach ($bookingStatuses as $status)
                                <option value="{{ $status->value }}" @selected($booking->booking_status === $status)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
                            Simpan Status Pengerjaan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

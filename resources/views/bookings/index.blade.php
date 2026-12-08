<x-app-layout title="Booking Saya">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Riwayat &amp; Status Booking</h1>
                <p class="text-sm text-gray-500 mt-0.5">Pantau status pembayaran, proses cuci sepatu, dan beri ulasan.</p>
            </div>
            <a href="{{ route('catalog.index') }}"
               class="inline-flex items-center rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                + Booking Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        @if ($bookings->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-gray-300 p-12 text-center">
                <p class="text-lg font-semibold text-gray-800">Anda belum memiliki riwayat booking</p>
                <p class="text-sm text-gray-500 mt-1">Yuk pesan layanan perawatan sepatu pertama Anda sekarang.</p>
                <a href="{{ route('catalog.index') }}"
                   class="mt-5 inline-flex items-center rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Lihat Katalog Layanan
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    <div class="rounded-2xl bg-white border border-gray-200 p-5 sm:p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-sm font-bold text-gray-900">{{ $booking->booking_code }}</span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->payment_status->badgeClasses() }}">
                                    {{ $booking->payment_status->label() }}
                                </span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->booking_status->badgeClasses() }}">
                                    {{ $booking->booking_status->label() }}
                                </span>
                            </div>

                            <div class="text-sm text-gray-600">
                                @foreach ($booking->items as $item)
                                    <p>
                                        <span class="font-medium text-gray-900">{{ $item->service->name }}</span>
                                        &mdash; {{ $item->technician->name }} ({{ $item->booking_date->format('d M Y') }}, {{ $item->booking_time }})
                                    </p>
                                @endforeach
                            </div>

                            <p class="text-xs text-gray-400">Dibuat pada {{ $booking->created_at->format('d M Y, H:i') }}</p>
                        </div>

                        <div class="flex md:flex-col items-center md:items-end justify-between gap-3 shrink-0">
                            <p class="text-lg font-bold text-teal-700">{{ $booking->formattedTotal() }}</p>
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Detail &amp; Aksi
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

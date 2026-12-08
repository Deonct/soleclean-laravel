<x-app-layout title="Kelola Transaksi Booking">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Transaksi &amp; Verifikasi Pembayaran</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="mb-6 rounded-2xl bg-white border border-gray-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking / pelanggan..."
                   class="rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">

            <select name="payment_status" class="rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                <option value="">Semua Status Pembayaran</option>
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status->value }}" @selected(request('payment_status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            <select name="booking_status" class="rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                <option value="">Semua Status Order</option>
                @foreach ($bookingStatuses as $status)
                    <option value="{{ $status->value }}" @selected(request('booking_status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Filter
                </button>
                <a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>

        <div class="rounded-2xl bg-white border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Kode &amp; Tanggal</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Layanan</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3">Status Order</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($bookings as $booking)
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4">
                                    <p class="font-mono font-bold text-gray-900">{{ $booking->booking_code }}</p>
                                    <p class="text-xs text-gray-400">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $booking->user->phone ?? $booking->user->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    @foreach ($booking->items as $item)
                                        <p>{{ $item->service->name }} ({{ $item->technician->name }})</p>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 font-bold text-teal-700">{{ $booking->formattedTotal() }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->payment_status->badgeClasses() }}">
                                        {{ $booking->payment_status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->booking_status->badgeClasses() }}">
                                        {{ $booking->booking_status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.bookings.show', $booking) }}"
                                       class="inline-flex rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada data transaksi ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    </div>
</x-app-layout>

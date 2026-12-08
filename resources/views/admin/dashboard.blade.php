<x-app-layout title="Admin Dashboard Analitik">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Analitik Pendapatan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Ringkasan performa studio cuci sepatu, verifikasi pembayaran, dan tren pendapatan.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pendapatan Lunas</p>
                <p class="mt-2 text-2xl font-bold text-teal-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendapatan Bulan Ini</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Menunggu Verifikasi Bayar</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">{{ $pendingVerifications }} pesanan</p>
            </div>
            <div class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Booking Aktif</p>
                <p class="mt-2 text-2xl font-bold text-sky-700">{{ $activeBookings }} pesanan</p>
            </div>
        </div>

        <!-- Charts & Top Services -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
            <div class="lg:col-span-8 rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Grafik Pendapatan 6 Bulan Terakhir</h2>
                <div class="h-72">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Layanan Terlaris</h2>
                    <div class="space-y-3">
                        @forelse ($topServices as $service)
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-gray-800 truncate pr-2">{{ $service->name }}</span>
                                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700 shrink-0">
                                    {{ $service->booking_items_count }}x
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada data transaksi.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Status Order</h2>
                    <div class="space-y-2.5 text-sm">
                        @foreach ($statusCounts as $row)
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">{{ $row['label'] }}</span>
                                <span class="font-bold text-gray-900">{{ $row['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="rounded-2xl bg-white border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Transaksi Booking Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                    Lihat Semua &rarr;
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentBookings as $booking)
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4 font-mono font-semibold text-gray-900">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4">{{ $booking->user->name }}</td>
                                <td class="px-6 py-4 font-semibold text-teal-700">{{ $booking->formattedTotal() }}</td>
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
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold text-teal-600 hover:text-teal-700">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada booking masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('revenueChart');
                if (!ctx || typeof Chart === 'undefined') {
                    return;
                }

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: @json($chartRevenues),
                            backgroundColor: 'rgba(13, 148, 136, 0.85)',
                            borderColor: 'rgb(13, 148, 136)',
                            borderWidth: 1,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>

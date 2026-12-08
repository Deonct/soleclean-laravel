@use('App\BookingStatus')
@use('App\PaymentStatus')

<x-app-layout :title="'Booking ' . $booking->booking_code">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                    &larr; Kembali ke Daftar Booking
                </a>
                <h1 class="mt-1 text-2xl font-bold text-gray-900 font-mono">{{ $booking->booking_code }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $booking->payment_status->badgeClasses() }}">
                    Pembayaran: {{ $booking->payment_status->label() }}
                </span>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $booking->booking_status->badgeClasses() }}">
                    Status: {{ $booking->booking_status->label() }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Booked Services & Reviews -->
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Detail Layanan Dipesan</h2>
                    <div class="divide-y divide-gray-100">
                        @foreach ($booking->items as $item)
                            <div class="py-4 first:pt-0 last:pb-0 flex justify-between gap-4">
                                <div class="space-y-1">
                                    <h3 class="font-bold text-gray-900">{{ $item->service->name }}</h3>
                                    <p class="text-sm text-gray-600">
                                        Teknisi: <span class="font-medium text-gray-900">{{ $item->technician->name }}</span>
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        Jadwal: <span class="font-medium text-gray-900">{{ $item->booking_date->format('d M Y') }} &bull; {{ $item->booking_time }} WIB</span>
                                    </p>
                                    @if ($item->shoe_brand)
                                        <p class="text-xs text-gray-500">Sepatu: {{ $item->shoe_brand }}</p>
                                    @endif
                                    @if ($item->notes)
                                        <p class="text-xs text-gray-500 italic">Catatan: "{{ $item->notes }}"</p>
                                    @endif
                                </div>
                                <div class="text-right font-bold text-teal-700 shrink-0">
                                    {{ $item->formattedPrice() }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($booking->notes)
                        <div class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600">
                            <span class="font-semibold text-gray-800">Catatan Pesanan:</span> {{ $booking->notes }}
                        </div>
                    @endif

                    <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Total Tagihan</span>
                        <span class="text-2xl font-bold text-teal-700">{{ $booking->formattedTotal() }}</span>
                    </div>
                </div>

                <!-- Review Section (Only when Completed) -->
                @if ($booking->booking_status === BookingStatus::Completed)
                    <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-5">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Beri Ulasan Layanan</h2>
                            <p class="text-sm text-gray-500">Bagikan pengalaman Anda untuk membantu pelanggan lain.</p>
                        </div>

                        @foreach ($booking->items->unique('service_id') as $item)
                            @php
                                $existingReview = $booking->reviews->firstWhere('service_id', $item->service_id);
                            @endphp
                            <form method="POST" action="{{ route('reviews.store', $booking) }}"
                                  class="rounded-xl border border-gray-200 p-4 space-y-3 bg-slate-50/50">
                                @csrf
                                <input type="hidden" name="service_id" value="{{ $item->service_id }}">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-gray-900">{{ $item->service->name }}</span>
                                    @if ($existingReview)
                                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                            Sudah Diulas
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <x-input-label value="Rating (1-5 Bintang)" />
                                    <select name="rating" class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                        @for ($star = 5; $star >= 1; $star--)
                                            <option value="{{ $star }}" @selected(($existingReview?->rating ?? 5) === $star)>
                                                {{ str_repeat('★', $star) }} ({{ $star }} Bintang)
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <x-input-label value="Komentar" />
                                    <textarea name="comment" rows="2" placeholder="Ceritakan hasil cucian sepatu Anda..."
                                              class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ $existingReview?->comment }}</textarea>
                                </div>

                                <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-700 transition">
                                    {{ $existingReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Payment Proof & Actions -->
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-gray-900">Status Pembayaran</h2>

                    @if ($booking->payment_notes && $booking->payment_status === PaymentStatus::Rejected)
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">
                            <p class="font-semibold">Alasan Penolakan Admin:</p>
                            <p class="mt-0.5">{{ $booking->payment_notes }}</p>
                        </div>
                    @endif

                    @if ($booking->paymentProofUrl())
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Bukti Transfer Terunggah</p>
                            <a href="{{ $booking->paymentProofUrl() }}" target="_blank" class="block overflow-hidden rounded-xl border border-gray-200">
                                <img src="{{ $booking->paymentProofUrl() }}" alt="Bukti Transfer" class="w-full max-h-72 object-contain bg-gray-50">
                            </a>
                        </div>
                    @endif

                    @if ($booking->canUploadPaymentProof())
                        <div class="rounded-xl bg-slate-50 border border-gray-200 p-4 text-xs text-gray-600 space-y-1">
                            <p class="font-semibold text-gray-800">Transfer ke Rekening Resmi:</p>
                            <p>BCA: <span class="font-semibold">1234 567 890</span> (a.n. SoleClean Studio)</p>
                            <p>Mandiri: <span class="font-semibold">9870 0012 3456</span> (a.n. SoleClean Studio)</p>
                        </div>

                        <form method="POST" action="{{ route('bookings.upload-proof', $booking) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="payment_proof" value="{{ $booking->payment_proof ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }}" />
                                <input id="payment_proof" type="file" name="payment_proof" accept="image/*" required
                                       class="mt-1.5 block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                                Kirim Bukti Transfer
                            </button>
                        </form>
                    @elseif ($booking->payment_status === PaymentStatus::PendingVerification)
                        <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-3">
                            Bukti transfer Anda sedang diperiksa oleh Admin. Mohon tunggu konfirmasi.
                        </p>
                    @elseif ($booking->payment_status === PaymentStatus::Paid)
                        <p class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                            Pembayaran Lunas diverifikasi pada {{ $booking->paid_at?->format('d M Y, H:i') }}.
                        </p>
                    @endif

                    @if ($booking->booking_status === BookingStatus::Pending && $booking->payment_status !== PaymentStatus::Paid)
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');"
                              class="pt-3 border-t border-gray-100">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-xl border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

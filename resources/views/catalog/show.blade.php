<x-app-layout :title="$service->name">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-6">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-teal-700">
                &larr; Kembali ke Katalog Layanan
            </a>
        </div>

        <x-flash-messages />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Service Details & Reviews -->
            <div class="lg:col-span-7 space-y-8">
                <div class="overflow-hidden rounded-2xl bg-white border border-gray-200 shadow-sm">
                    <div class="aspect-[16/9] bg-gradient-to-br from-teal-50 to-slate-100">
                        @if ($service->imageUrl())
                            <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-teal-700/40">
                                <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">
                                {{ $service->category->name }}
                            </span>
                            <span class="text-xs font-medium text-gray-500">
                                Estimasi pengerjaan: {{ $service->duration_minutes }} menit
                            </span>
                            @if ($service->reviews_count > 0)
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    ★ {{ number_format((float) $service->reviews_avg_rating, 1) }} ({{ $service->reviews_count }} ulasan)
                                </span>
                            @endif
                        </div>

                        <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-gray-900">{{ $service->name }}</h1>
                        <p class="mt-2 text-2xl font-bold text-teal-700">{{ $service->formattedPrice() }}</p>
                        <p class="mt-4 text-gray-600 leading-relaxed">{{ $service->description }}</p>
                    </div>
                </div>

                <!-- Reviews List -->
                <div class="rounded-2xl bg-white border border-gray-200 p-6 sm:p-8 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">
                        Ulasan Pelanggan ({{ $service->reviews_count }})
                    </h2>

                    @if ($service->reviews->isEmpty())
                        <p class="text-sm text-gray-500">Belum ada ulasan untuk layanan ini.</p>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach ($service->reviews as $review)
                                <div class="py-4 first:pt-0 last:pb-0">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-sm text-gray-900">{{ $review->user->name }}</span>
                                        <span class="text-sm text-amber-500">
                                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                        </span>
                                    </div>
                                    @if ($review->comment)
                                        <p class="mt-1.5 text-sm text-gray-600">{{ $review->comment }}</p>
                                    @endif
                                    <p class="mt-1 text-xs text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Booking Schedule Picker -->
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-2xl bg-white border border-gray-200 p-6 sm:p-8 shadow-sm"
                     x-data="schedulePicker({
                         technicianId: '{{ old('technician_id', $technicians->first()?->id ?? '') }}',
                         bookingDate: '{{ old('booking_date', now()->toDateString()) }}',
                         selectedTime: '{{ old('booking_time', '') }}',
                         availabilityUrl: '{{ route('catalog.availability') }}'
                     })">
                    <h2 class="text-xl font-bold text-gray-900">Atur Jadwal &amp; Teknisi</h2>
                    <p class="text-sm text-gray-500 mt-1">Pilih teknisi, tanggal, dan slot jam yang masih tersedia.</p>

                    <form method="POST" action="{{ route('cart.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        <!-- Technician -->
                        <div>
                            <x-input-label for="technician_id" value="Pilih Teknisi Sepatu" />
                            <select id="technician_id" name="technician_id" x-model="technicianId" @change="fetchAvailability()"
                                    required
                                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                @forelse ($technicians as $technician)
                                    <option value="{{ $technician->id }}">
                                        {{ $technician->name }} ({{ $technician->specialty }})
                                    </option>
                                @empty
                                    <option value="">Belum ada teknisi tersedia</option>
                                @endforelse
                            </select>
                            <x-input-error :messages="$errors->get('technician_id')" class="mt-1" />
                        </div>

                        <!-- Booking Date -->
                        <div>
                            <x-input-label for="booking_date" value="Tanggal Kedatangan / Drop-Off" />
                            <input id="booking_date" type="date" name="booking_date"
                                   x-model="bookingDate" @change="fetchAvailability()"
                                   min="{{ now()->toDateString() }}"
                                   required
                                   class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <x-input-error :messages="$errors->get('booking_date')" class="mt-1" />
                        </div>

                        <!-- Time Slots -->
                        <div>
                            <div class="flex items-center justify-between">
                                <x-input-label value="Pilih Slot Jam" />
                                <span x-show="loading" class="text-xs text-teal-600">Memeriksa jadwal...</span>
                            </div>
                            <div class="mt-2 grid grid-cols-3 gap-2">
                                @foreach ($timeSlots as $slot)
                                    <label class="relative">
                                        <input type="radio" name="booking_time" value="{{ $slot }}"
                                               x-model="selectedTime"
                                               :disabled="isBooked('{{ $slot }}')"
                                               class="peer sr-only" required>
                                        <div class="cursor-pointer rounded-xl border px-3 py-2.5 text-center text-sm font-semibold transition
                                                    peer-checked:border-teal-600 peer-checked:bg-teal-600 peer-checked:text-white
                                                    peer-disabled:cursor-not-allowed peer-disabled:bg-gray-100 peer-disabled:text-gray-400 peer-disabled:border-gray-200
                                                    border-gray-300 text-gray-700 hover:border-teal-400">
                                            <span>{{ $slot }}</span>
                                            <span x-show="isBooked('{{ $slot }}')" class="block text-[10px] font-normal">Penuh</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('booking_time')" class="mt-1" />
                        </div>

                        <!-- Shoe Brand -->
                        <div>
                            <x-input-label for="shoe_brand" value="Merek / Jenis Sepatu (Opsional)" />
                            <input id="shoe_brand" type="text" name="shoe_brand" value="{{ old('shoe_brand') }}"
                                   placeholder="Contoh: Nike Air Force 1 / Suede Hitam"
                                   class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <x-input-error :messages="$errors->get('shoe_brand')" class="mt-1" />
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" value="Catatan Khusus (Opsional)" />
                            <textarea id="notes" name="notes" rows="2"
                                      placeholder="Contoh: Ada noda tinta di bagian toebox"
                                      class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                        </div>

                        @auth
                            <button type="submit"
                                    @if ($technicians->isEmpty()) disabled @endif
                                    class="w-full rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50 transition">
                                + Tambah ke Keranjang Booking
                            </button>
                        @else
                            <a href="{{ route('login') }}"
                               class="block w-full text-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                                Masuk untuk Melanjutkan Booking
                            </a>
                        @endauth
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function schedulePicker(config) {
                return {
                    technicianId: config.technicianId,
                    bookingDate: config.bookingDate,
                    selectedTime: config.selectedTime,
                    bookedSlots: [],
                    loading: false,
                    init() {
                        this.fetchAvailability();
                    },
                    isBooked(slot) {
                        return this.bookedSlots.includes(slot);
                    },
                    async fetchAvailability() {
                        if (!this.technicianId || !this.bookingDate) {
                            return;
                        }
                        this.loading = true;
                        try {
                            const url = `${config.availabilityUrl}?technician_id=${encodeURIComponent(this.technicianId)}&date=${encodeURIComponent(this.bookingDate)}`;
                            const response = await fetch(url);
                            if (response.ok) {
                                const data = await response.json();
                                this.bookedSlots = data.booked_slots || [];
                                if (this.bookedSlots.includes(this.selectedTime)) {
                                    this.selectedTime = '';
                                }
                            }
                        } catch (e) {
                            this.bookedSlots = [];
                        } finally {
                            this.loading = false;
                        }
                    }
                };
            }
        </script>
    @endpush
</x-app-layout>

<x-app-layout title="Edit Teknisi">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Edit Teknisi: {{ $technician->name }}</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <form method="POST" action="{{ route('admin.technicians.update', $technician) }}" enctype="multipart/form-data"
              class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Lengkap" />
                <input id="name" type="text" name="name" value="{{ old('name', $technician->name) }}" required
                       class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <x-input-label for="specialty" value="Spesialisasi" />
                <input id="specialty" type="text" name="specialty" value="{{ old('specialty', $technician->specialty) }}" required
                       class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <x-input-label for="phone" value="No. WhatsApp / Telepon (Opsional)" />
                <input id="phone" type="text" name="phone" value="{{ old('phone', $technician->phone) }}"
                       class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <x-input-label for="photo" value="Ganti Foto Profil (Opsional)" />
                @if ($technician->photoUrl())
                    <img src="{{ $technician->photoUrl() }}" alt="{{ $technician->name }}" class="mt-2 h-20 w-20 rounded-full object-cover border border-gray-200">
                @endif
                <input id="photo" type="file" name="photo" accept="image/*"
                       class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-teal-700">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $technician->is_available)) class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                <span>Tersedia untuk menerima booking</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Perbarui Teknisi
                </button>
                <a href="{{ route('admin.technicians.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>

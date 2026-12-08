<x-app-layout title="Edit Layanan">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Edit Layanan: {{ $service->name }}</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data"
              class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="category_id" value="Kategori" />
                <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $service->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="name" value="Nama Layanan" />
                <input id="name" type="text" name="name" value="{{ old('name', $service->name) }}" required
                       class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price" value="Harga (Rp)" />
                    <input id="price" type="number" name="price" value="{{ old('price', $service->price) }}" min="1000" required
                           class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>
                <div>
                    <x-input-label for="duration_minutes" value="Estimasi Durasi (Menit)" />
                    <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="15" max="600" required
                           class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi Layanan" />
                <textarea id="description" name="description" rows="4" required
                          class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">{{ old('description', $service->description) }}</textarea>
            </div>

            <div>
                <x-input-label for="image" value="Ganti Gambar Layanan (Opsional)" />
                @if ($service->imageUrl())
                    <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" class="mt-2 h-28 rounded-xl object-cover border border-gray-200">
                @endif
                <input id="image" type="file" name="image" accept="image/*"
                       class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-teal-700">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active)) class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                <span>Tampilkan layanan di katalog (Aktif)</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Perbarui Layanan
                </button>
                <a href="{{ route('admin.services.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>

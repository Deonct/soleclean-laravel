<x-app-layout title="Edit Kategori">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Edit Kategori: {{ $category->name }}</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="rounded-2xl bg-white border border-gray-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="name" value="Nama Kategori" />
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div>
                <x-input-label for="description" value="Deskripsi (Opsional)" />
                <textarea id="description" name="description" rows="3"
                          class="mt-1 block w-full rounded-xl border-gray-300 text-sm focus:border-teal-500 focus:ring-teal-500">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Perbarui Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>

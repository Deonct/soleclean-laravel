<x-app-layout title="Kelola Teknisi Sepatu">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Kelola Teknisi Sepatu</h1>
            <a href="{{ route('admin.technicians.create') }}"
               class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                + Tambah Teknisi
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('admin.partials.nav')
        <x-flash-messages />

        <div class="rounded-2xl bg-white border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Nama Teknisi</th>
                        <th class="px-6 py-3">Spesialisasi</th>
                        <th class="px-6 py-3">No. Telepon</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($technicians as $technician)
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $technician->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $technician->specialty }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $technician->phone ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $technician->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $technician->is_available ? 'Tersedia' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.technicians.edit', $technician) }}" class="font-semibold text-teal-600 hover:text-teal-700">Edit</a>
                                <form method="POST" action="{{ route('admin.technicians.destroy', $technician) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan teknisi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-rose-600 hover:text-rose-700">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada teknisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $technicians->links() }}</div>
    </div>
</x-app-layout>

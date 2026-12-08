<div class="mb-6 flex flex-wrap gap-2 border-b border-gray-200 pb-4">
    <a href="{{ route('admin.dashboard') }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Dashboard Analitik
    </a>
    <a href="{{ route('admin.bookings.index') }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.bookings.*') ? 'bg-teal-600 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Transaksi Booking
    </a>
    <a href="{{ route('admin.categories.index') }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.categories.*') ? 'bg-teal-600 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Kategori
    </a>
    <a href="{{ route('admin.services.index') }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.services.*') ? 'bg-teal-600 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Layanan
    </a>
    <a href="{{ route('admin.technicians.index') }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.technicians.*') ? 'bg-teal-600 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Teknisi
    </a>
</div>

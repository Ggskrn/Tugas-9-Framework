<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <div class="overflow-x-auto">

            {{-- Notifikasi sukses atau error --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-600 font-semibold">
                    {{ session('success') }}
                </div>
            @elseif (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-600 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FORM PENCARIAN --}}
            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit"
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari
                </button>
            </form>

            {{-- Tombol tambah produk --}}
            <div class="mb-4">
                <a href="{{ route('product-create') }}">
                    <button
                        class="px-6 py-3 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-150 ease-in-out">
                        + Tambah Produk
                    </button>
                </a>
            </div>

            {{-- TABEL PRODUK --}}
            <table class="min-w-full border-collapse border border-gray-200 rounded-lg shadow">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                        <th class="px-4 py-3 border border-gray-200 w-16">No</th>

                        <th class="px-4 py-3 border border-gray-200">Product Name</th>

                        {{-- Sorting Kolom Unit --}}
                        <th class="px-4 py-3 border border-gray-200">
                            <a href="?sort=unit&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
                                Unit
                                @if (request('sort') === 'unit')
                                    {{ request('dir') === 'asc' ? '▲' : '▼' }}
                                @else
                                    ⇅
                                @endif
                            </a>
                        </th>

                        {{-- Sorting Kolom Type --}}
                        <th class="px-4 py-3 border border-gray-200">
                            <a href="?sort=type&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
                                Type
                                @if (request('sort') === 'type')
                                    {{ request('dir') === 'asc' ? '▲' : '▼' }}
                                @else
                                    ⇅
                                @endif
                            </a>
                        </th>

                        {{-- Sorting Kolom Information --}}
                        <th class="px-4 py-3 border border-gray-200">
                            <a href="?sort=information&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
                                Information
                                @if (request('sort') === 'information')
                                    {{ request('dir') === 'asc' ? '▲' : '▼' }}
                                @else
                                    ⇅
                                @endif
                            </a>
                        </th>

                        {{-- Sorting Kolom Qty --}}
                        <th class="px-4 py-3 border border-gray-200">
                            <a href="?sort=qty&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
                                Qty
                                @if (request('sort') === 'qty')
                                    {{ request('dir') === 'asc' ? '▲' : '▼' }}
                                @else
                                    ⇅
                                @endif
                            </a>
                        </th>

                        {{-- Sorting Kolom Producer --}}
                        <th class="px-4 py-3 border border-gray-200">
                            <a href="?sort=producer&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
                                Producer
                                @if (request('sort') === 'producer')
                                    {{ request('dir') === 'asc' ? '▲' : '▼' }}
                                @else
                                    ⇅
                                @endif
                            </a>
                        </th>

                        <th class="px-4 py-3 border border-gray-200 text-center w-32">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php $i = ($data->currentPage() - 1) * $data->perPage() + 1; @endphp
                    @forelse ($data as $item)
                        <tr class="bg-white hover:bg-gray-50 transition">
                            <td class="px-4 py-2 border border-gray-200 text-center">{{ $i++ }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-detail', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 hover:underline">
                                   {{ $item->product_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200 text-center">{{ $item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200 text-center">
                                <a href="{{ route('product-edit', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium mr-2">Edit</a>
                                <form action="{{ route('product-delete', $item->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium"
                                        onclick="return confirm('Yakin ingin menghapus produk {{ $item->product_name }}?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-red-600 py-3 font-semibold">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $data->appends(request()->only(['search', 'sort', 'dir']))->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

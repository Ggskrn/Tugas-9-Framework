<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container mx-auto mt-5">
                        <h2 class="mb-5 text-2xl font-bold text-gray-700">
                            Detail Produk: {{ $product->product_name }}
                        </h2>

                        <div class="bg-gray-50 p-6 rounded-lg shadow-inner">
                            <table class="min-w-full border border-gray-200">
                                <tbody>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200 w-1/4">Product Name</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->product_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200">Unit</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->unit }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200">Type</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->type }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200">Information</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->information }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200">Quantity</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->qty }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2 border border-gray-200">Producer</th>
                                        <td class="px-4 py-2 border border-gray-200">{{ $product->producer }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('product-index') }}"
                               class="inline-block px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-150 ease-in-out">
                                ← Kembali ke Daftar Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

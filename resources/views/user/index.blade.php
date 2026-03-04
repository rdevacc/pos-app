@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="text-2xl font-bold pl-4 mb-4">Users</h2>

{{-- Table --}}
<div class="overflow-x-auto px-4">
    <table class="table-auto md:table-fixed w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Produk</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Kategori</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Harga</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Stok</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-700">1</td>
                <td class="px-4 py-3 text-sm text-gray-700">Kopi Arabica</td>
                <td class="px-4 py-3 text-sm text-gray-700">Minuman</td>
                <td class="px-4 py-3 text-sm text-gray-700">Rp 25.000</td>
                <td class="px-4 py-3 text-sm text-gray-700">50</td>
                <td class="px-4 py-3 text-sm text-center">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs mr-1">Edit</button>
                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-700">2</td>
                <td class="px-4 py-3 text-sm text-gray-700">Nasi Goreng</td>
                <td class="px-4 py-3 text-sm text-gray-700">Makanan</td>
                <td class="px-4 py-3 text-sm text-gray-700">Rp 20.000</td>
                <td class="px-4 py-3 text-sm text-gray-700">30</td>
                <td class="px-4 py-3 text-sm text-center">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs mr-1">Edit</button>
                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-700">3</td>
                <td class="px-4 py-3 text-sm text-gray-700">Teh Manis</td>
                <td class="px-4 py-3 text-sm text-gray-700">Minuman</td>
                <td class="px-4 py-3 text-sm text-gray-700">Rp 5.000</td>
                <td class="px-4 py-3 text-sm text-gray-700">100</td>
                <td class="px-4 py-3 text-sm text-center">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs mr-1">Edit</button>
                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

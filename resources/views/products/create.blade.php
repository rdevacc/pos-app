@extends('layouts.app')

@section('title','Products')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">

    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">

        <div>

            <h1 class="text-lg font-semibold text-gray-800">
                Tambah Data Produk
            </h1>

        </div>

    </div>

    <div class="p-6">

        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.create-submit') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori
                        </label>
                        <select name="category_id"
                            class="w-full {{ $errors->has('category_id') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                            <option value="">Pilih Kategori</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- Supplier -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Supplier
                        </label>
                        <select name="supplier_id"
                            class="w-full {{ $errors->has('supplier_id') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                            <option value="">Pilih Supplier</option>

                            @foreach ($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->owner_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('supplier_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Produk
                        </label>
                        <input type="text"
                            name="name"
                            value="{{ old('name') }}"
                            autocomplete="off"
                            class="w-full {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- SKU -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            SKU
                        </label>
                        <input type="text"
                            name="sku"
                            value="{{ old('sku') }}"
                            class="w-full {{ $errors->has('sku') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                            
                        @error('sku')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Harga
                        </label>
                        <input type="text"
                            name="price"
                            value="{{ old('price') }}"
                            id="price" autocomplete="off"
                            class="w-full {{ $errors->has('price') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                            
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Stock -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Stok
                        </label>
                        <input type="number"
                            value="{{ old('stock') }}"
                            name="stock"
                            class="w-full {{ $errors->has('stock') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Description full width -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="3"
                            class="w-full {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"></textarea>
                    
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>                  
                        @enderror
                    
                    </div>

                </div>


                <!-- Button -->
                <div class="flex justify-end mt-6 gap-2">

                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Batal
                    </a>

                    <button type="submit"
                        id="btn-submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center gap-2">

                        <span class="btn-text">Simpan</span>

                        <span class="btn-loading hidden">
                            <span class="iconify animate-spin"
                                data-icon="tabler:loader"
                                data-width="18"></span>
                        </span>

                    </button>

                </div>

            </form>

        </div>

</div>


</div>
@endsection
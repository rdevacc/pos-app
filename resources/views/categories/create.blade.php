@extends('layouts.app')

@section('title','Category')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">

    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">

        <div>

            <h1 class="text-lg font-semibold text-gray-800">
                Tambah Data Kategori
            </h1>

        </div>

    </div>

    <div class="p-6">

        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">

            <form action="{{ route('categories.create-submit') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-4">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Kategori
                        </label>
                        <input type="text"
                            name="name"
                            autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                    </div>

                    
                    <!-- Description full width -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"></textarea>
                    </div>

                </div>


                <!-- Button -->
                <div class="flex justify-end mt-6 gap-2">

                    <a href="{{ route('categories.index') }}"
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
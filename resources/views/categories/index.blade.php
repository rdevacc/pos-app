@extends('layouts.app')

@section('title','Categories')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-200">


    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">

        <div>

            <h1 class="text-lg font-semibold text-gray-800">
                Kategori
            </h1>

            <p class="text-sm text-gray-500">
                Kelola semua Kategori
            </p>

        </div>


        <a id="btnCreate"
            href="{{ route('categories.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

            Tambah Kategori

        </a>

    </div>


    {{-- Table --}}
    <div class="p-6">

        <div class="bg-white rounded-xl shadow border border-gray-200 p-4">

            <div class="overflow-x-auto">

                <table id="tableCategories"

                class="w-full text-sm"

                data-url="{{ route('categories.data') }}">

                    <thead>

                        <tr class="bg-gray-50 text-gray-700">

                            <th class="px-4 py-3 w-12">No</th>

                            <th class="px-4 py-3">Nama</th>

                            <th class="px-4 py-3">Description</th>

                            <th class="px-4 py-3 text-center min-w-30">Action</th>

                        </tr>

                    </thead>

                    <tbody></tbody>

                </table>

            </div>

        </div>

    </div>


</div>

@endsection
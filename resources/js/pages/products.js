import $ from 'jquery';
import 'datatables.net-dt';

import '../helper/price';

$(function(){

    const url = $('#tableProducts').data('url');

    const table = $('#tableProducts').DataTable({

        processing:true,

        serverSide:true,

        pageLength: 50,

        ajax: url,

        columns:[

            {data:'DT_RowIndex', orderable:false, searchable:false},

            {
                data: 'name',
                name: 'name'
            
            },

            {
                data: 'sku',
                name: 'sku'
            },

            {
                data:'category',
                name: 'category.name',
                defaultContent:'-'},

            {
                data: 'supplier',
                name: 'supplier.owner_name',
                defaultContent:'-'
            },

            {
                data:'price',
                name: 'price',
                render:data => 'Rp ' + data
            },

            {
                data:'stock',
                name: 'stock'
            },

            {
                data:'action',
                orderable:false,
                searchable:false
            }

        ],

    });

    // FIX EDIT BUTTON

    $('#tableProducts').on('click','.btn-edit',function(){

        const btn = $(this);

        const id = $(this).data('id');

        // disable button
        btn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');

        window.location.href = `/inventory/products/${id}/edit`;

    });


    // FIX DELETE BUTTON

    $('#tableProducts').on('click', '.btn-delete', function () {

        const btn = $(this);

        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus produk?',
            text: 'Data tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {

                // disable button
                btn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');

                fetch(`/inventory/products/${id}`, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(res => {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // $('#tableProducts').DataTable().ajax.reload(null, false);
                    table.ajax.reload(() => {
                        table.page('first').draw(false);
                    });

                });

            }

        });

    });


    // Disable Button

    $('form').on('submit', function () {

        const btn = $(this).find('button[type="submit"]');

        btn.prop('disabled', true)
        .addClass('opacity-50 cursor-not-allowed');

        btn.find('.btn-text').text('Menyimpan...');

        btn.find('.btn-loading').removeClass('hidden');

    });

});
import $ from 'jquery';
import 'datatables.net-dt';

$(function(){

    const url = $('#tableCategories').data('url');

    $('#tableCategories').DataTable({

        processing:true,

        serverSide:true,

        pageLength: 50,

        ajax: url,

        columns:[

            {data:'DT_RowIndex', orderable:false, searchable:false},

            {data:'name'},

            {
                data: 'description',
                name: 'description'
            },

            {
                data:'action',
                orderable:false,
                searchable:false
            }

        ],

    });

    // FIX EDIT BUTTON

    $('#tableCategories').on('click','.btn-edit',function(){

        const id = $(this).data('id');

        alert('Edit ID: '+id);

    });


    // FIX DELETE BUTTON

    $('#tableCategories').on('click','.btn-delete',function(){

        const id = $(this).data('id');

        if(confirm('Hapus data?')){

            alert('Delete ID: '+id);

        }

    });


    $('form').on('submit', function () {

        const btn = $(this).find('button[type="submit"]');

        btn.prop('disabled', true)
        .addClass('opacity-50 cursor-not-allowed');

        btn.find('.btn-text').text('Menyimpan...');

        btn.find('.btn-loading').removeClass('hidden');

    });

});
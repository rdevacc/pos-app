import $ from 'jquery';
import 'datatables.net-dt';

$(function(){

    const url = $('#tableSuppliers').data('url');

    $('#tableSuppliers').DataTable({

        processing:true,

        serverSide:true,

        pageLength: 50,

        ajax: url,

        columns:[

            {data:'DT_RowIndex', orderable:false, searchable:false},

            {
                data: 'owner_name',
                name: 'owner_name'
            },

            {
                data: 'owner_phone',
                name: 'owner_phone'
            },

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

        columnDefs: [
            {
                targets: 3,
                className: "text-left",
                type: "string"
            }
        ]

    });

    // FIX EDIT BUTTON

    $('#tableSuppliers').on('click','.btn-edit',function(){

        const id = $(this).data('id');

        alert('Edit ID: '+id);

    });


    // FIX DELETE BUTTON

    $('#tableSuppliers').on('click','.btn-delete',function(){

        const id = $(this).data('id');

        if(confirm('Hapus data?')){

            alert('Delete ID: '+id);

        }

    });

});
<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService){
        $this->supplierService = $supplierService;
    }

    public function index(){
        return view('suppliers.index');
    }

    public function data(Request $request)
    {
       $query = $this->supplierService->query();

        return DataTables::of($query)

            ->addIndexColumn()

            ->editColumn('name', function ($supplier) {
                return $supplier->name;
            })

            ->editColumn('owner_name', function ($supplier) {
                return $supplier->owner_name;
            })

            ->editColumn('owner_phone', function ($supplier) {
                return $supplier->owner_phone;
            })

            ->editColumn('description', function ($supplier) {
                return $supplier->description;
            })

            ->addColumn('action', function ($product) {
                return '
                    <div class="flex">
                        <button class="btn-edit px-3 py-1 bg-amber-400 text-black rounded-lg hover:bg-yellow-300 inline-flex items-center gap-1" data-id="'.$product->id.'">
                            <span class="iconify" data-icon="tabler:edit" data-width="18"></span>
                        </button>

                        <button class="btn-delete px-3 py-1 bg-red-500 text-black rounded-lg hover:bg-red-400 ml-1 inline-flex items-center gap-1" data-id="'.$product->id.'">
                            <span class="iconify" data-icon="tabler:trash" data-width="18"></span>
                        </button>
                    </div>
                ';
            })

            ->rawColumns(['action'])

            ->make(true);
    }
}

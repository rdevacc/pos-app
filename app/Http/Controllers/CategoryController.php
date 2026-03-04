<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService){
        $this->categoryService = $categoryService;
    }

    public function index(){
        return view('categories.index');
    }

    public function data(Request $request)
    {
       $query = $this->categoryService->query();

        return DataTables::of($query)

            ->addIndexColumn()

            ->editColumn('name', function ($category) {
                return $category->name;
            })

            ->orderColumn('name', function ($query, $order) {
                $query->orderBy('categories.name', $order);
            }) 

            ->editColumn('description', function ($category) {
                return $category->description;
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


    /**
     * Create
     */
    public function create(){
        return view('categories.create');
    }


     /**
     * Store
     */
    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable|string'
        ]);

        $this->categoryService->create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori Berhasil disimpan');
    }
}

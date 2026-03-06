<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SupplierService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $supplierService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService,
        SupplierService $supplierService
        )
        {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->supplierService = $supplierService;
    }

    public function index(){        
        return view('products.index');
    }


    /**
     * * Data untuk DataTables AJAX *
     */
    public function data(){
        $query = $this->productService->query();

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('name', function ($product) {
                return $product->name;
            })
            ->editColumn('sku', function ($product) {
                return $product->sku;
            })
            ->addColumn('category', function ($product) {
                return $product->category->name ?? '-';
            })
            ->editColumn('supplier', function ($product) {
                return $product->supplier->owner_name ?? '-';
            })
            ->orderColumn('supplier', function ($query, $order) {
                $query->leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
                    ->orderBy('suppliers.owner_name', $order)
                    ->select('products.*');
            })
            ->editColumn('price', function ($product) {
                return $product->price;
            })
            ->editColumn('price', function ($product) {
                return number_format($product->price, 0, ',', '.');
            })
            ->editColumn('stock', function ($product) {
                return $product->stock . ' ' . $product->unit;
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
    public function create()
    {
        $categories = $this->categoryService->getAll();

        $suppliers = $this->supplierService->getAll();

        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Simpan produk
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $this->productService->create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk Berhasil disimpan');

    }


    /**
     * Edit
     */
    public function edit($id)
    {
        $categories = $this->categoryService->getAll();
        
        $suppliers = $this->supplierService->getAll();

        $product = $this->productService->find($id);

        return view('products.edit', compact('categories', 'suppliers', 'product'));
    }


    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $this->productService->update($id, $validated);

       return redirect()->route('products.index')
            ->with('success', 'Produk Berhasil diupdate');

    }


    /**
     * Hapus
     */
    public function destroy($id)
    {
        $this->productService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);

    }


    /**
     * Clear Cache
     */
    public function clearCache()
    {
        $this->productService->clearCache();

        return redirect()->back()->with('success', 'Cache berhasil dibersihkan');

    }

}

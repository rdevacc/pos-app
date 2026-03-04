<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{

    public function getAll()
    {

        return Product::with(['category', 'supplier'])
            ->select('products.*')
            ->orderBy('name');
    }


    public function query()
    {
       $query = Product::with(['category','supplier'])
            ->select('products.*');

        // Ambil info order dari DataTables
        $order = request('order');

        // cek apakah user benar2 sorting kolom tertentu
        if ($order && isset($order[0]['column']) && $order[0]['column'] != 0) {
            return $query;
        }     
        
        // Default: selalu sort by created_at desc
        return $query->orderBy('products.id', 'desc');
    }


    public function find($id)
    {
        return Product::findOrFail($id);
    }


    public function create($data)
    {
        if (!empty($data['sku'])) {
            $data['sku'] = strtoupper($data['sku']);
        }

        $product = Product::create($data);

        return $product;
    }


    public function update($id, $data)
    {
        if (!empty($data['sku'])){
            $data['sku'] = strtoupper($data['sku']);
        }
        
        $product = Product::findOrFail($id)->update($data);

        return $product;
    }


    public function delete($id)
    {
        return Product::destroy($id);
    }


    public function clearCache()
    {
        Cache::forget(config('cache_keys.products'));
    }

}
<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierService
{
    
    public function getAll()
    {

        return Supplier::distinct()->orderBy('owner_name')->get();

    }

    public function query()
    {
        return Supplier::query()->select('suppliers.*');
    }



    public function getById($id)
    {

        return Supplier::findOrFail($id);

    }


    public function create(array $data)
    {

        return Supplier::create($data);

    }


    public function update($id, array $data)
    {

        $category = Supplier::findOrFail($id);

        $category->update($data);

        return $category;

    }


    public function delete($id)
    {

        $category = Supplier::findOrFail($id);

        return $category->delete();

    }

}
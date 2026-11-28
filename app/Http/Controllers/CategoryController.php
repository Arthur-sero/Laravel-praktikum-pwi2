<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryProduct;

class CategoryController extends Controller
{
    public function index()
    {
        // Eloquent ORM: ambil data kategori, 5 data per halaman
        $data_kategori = CategoryProduct::paginate(5);
 
        return view('pages.category.show', [
            'kategori' => $data_kategori,
        ]);
    }
 
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}

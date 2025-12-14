<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function create(Request $request)
    {
        $data = Produk::create($request->only('nama','harga','kategori_id'));
        return response()->json($data);
    }

    public function read()
    {
        return response()->json(Produk::all());
    }

    public function update(Request $request)
    {
        $data = Produk::findOrFail($request->id);
        $data->update($request->only('nama','harga','kategori_id'));
        return response()->json($data);
    }

    public function delete(Request $request)
    {
        Produk::destroy($request->id);
        return response()->json(['message' => 'Produk dihapus']);
    }
}

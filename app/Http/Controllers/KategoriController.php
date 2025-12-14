<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create(Request $request)
    {
        $data = Kategori::create($request->only('nama'));
        return response()->json($data);
    }

    public function read()
    {
        return response()->json(Kategori::all());
    }

    public function update(Request $request)
    {
        $data = Kategori::findOrFail($request->id);
        $data->update($request->only('nama'));
        return response()->json($data);
    }

    public function delete(Request $request)
    {
        Kategori::destroy($request->id);
        return response()->json(['message' => 'Kategori dihapus']);
    }
}

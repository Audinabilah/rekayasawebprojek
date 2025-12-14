<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        $data = Pelanggan::create($request->only('nama','email'));
        return response()->json($data);
    }

    public function read()
    {
        return response()->json(Pelanggan::all());
    }

    public function update(Request $request)
    {
        $data = Pelanggan::findOrFail($request->id);
        $data->update($request->only('nama','email'));
        return response()->json($data);
    }

    public function delete(Request $request)
    {
        Pelanggan::destroy($request->id);
        return response()->json(['message' => 'Pelanggan dihapus']);
    }
}

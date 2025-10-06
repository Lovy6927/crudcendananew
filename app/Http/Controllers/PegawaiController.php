<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // GET /api/pegawai
    public function index()
    {
        return response()->json(Pegawai::all(), 200);
    }

    // POST /api/pegawai
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'email' => 'required|email|unique:pegawais',
            'umur' => 'required|integer',
        ]);

        $pegawai = Pegawai::create($request->all());
        return response()->json($pegawai, 201);
    }

    // GET /api/pegawai/{id}
    public function show($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return response()->json($pegawai, 200);
    }

    // PUT /api/pegawai/{id}
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nama' => 'string',
            'jabatan' => 'string',
            'email' => 'email|unique:pegawais,email,' . $pegawai->id,
            'umur' => 'integer',
        ]);

        $pegawai->update($request->all());
        return response()->json($pegawai, 200);
    }

    // DELETE /api/pegawai/{id}
    public function destroy($id)
{
    $pegawai = Pegawai::findOrFail($id);
    $pegawai->delete();

    return response()->json([
        'message' => 'Pegawai berhasil dihapus'
    ], 200);
}

}

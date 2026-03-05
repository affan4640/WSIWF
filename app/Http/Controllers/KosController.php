<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;


class KosController extends Controller
{

    public function index()
    {
        $data = Kos::all();
        return view('admin.table', compact('data'));
    }

    public function store(Request $request)
{
    Kos::create([
        'nama_kos' => $request->nama_kos,
        'alamat' => $request->alamat,
        'harga_per_bulan' => $request->harga_per_bulan,
        'pemilik' => $request->pemilik
    ]);

    return redirect()->route('kos.index');
}

    public function destroy($id)
    {
        Kos::find($id)->delete();
        return redirect()->back();
    }
}

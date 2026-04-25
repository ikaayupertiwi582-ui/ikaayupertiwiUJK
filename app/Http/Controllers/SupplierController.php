<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $data = Supplier::all();
        return view('supplier.index', compact('data'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'telepon'       => 'required',
            'alamat'        => 'required',
            'bahan_disuplai'=> 'required',
            'status'        => 'required',
        ]);

        Supplier::create($request->all());
        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan!');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama'          => 'required',
            'telepon'       => 'required',
            'alamat'        => 'required',
            'bahan_disuplai'=> 'required',
            'status'        => 'required',
        ]);

        $supplier->update($request->all());
        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil dihapus!');
    }
}
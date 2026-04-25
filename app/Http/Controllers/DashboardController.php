<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBahan     = BahanBaku::count();
        $totalSupplier  = Supplier::count();
        $stokMenipis    = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')
                            ->where('stok', '>', 0)->count();
        $stokHabis      = BahanBaku::where('stok', 0)->count();
        $alertBahan     = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')
                            ->orWhere('stok', 0)->get();

        return view('dashboard', compact(
            'totalBahan',
            'totalSupplier',
            'stokMenipis',
            'stokHabis',
            'alertBahan'
        ));
    }
}
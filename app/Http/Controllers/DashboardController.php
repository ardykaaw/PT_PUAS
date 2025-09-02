<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gudang;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\StokGudang;
use App\Models\ProdukKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function bos()
    {
        // Get real statistics
        $totalProduk = StokGudang::sum('jumlah');
        $totalKategori = Kategori::count();
        $totalGudang = Gudang::count();
        $totalKaryawan = User::where('role', 'karyawan')->count();
        
        // Get low stock products (less than 10 units)
        $lowStockProducts = StokGudang::with(['produk.kategori', 'gudang'])
            ->where('jumlah', '<', 10)
            ->orderBy('jumlah', 'asc')
            ->take(5)
            ->get();
        
        // Get monthly sales data for chart
        $monthlySales = ProdukKeluar::select(
            DB::raw('MONTH(tanggal_keluar) as bulan'),
            DB::raw('SUM(jumlah) as total_unit')
        )
        ->whereYear('tanggal_keluar', date('Y'))
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get()
        ->map(function($item) {
            return [
                'bulan' => date('F', mktime(0, 0, 0, $item->bulan, 1)),
                'unit' => $item->total_unit
            ];
        });
        
        // Get top selling products
        $topProducts = StokGudang::with(['produk.kategori'])
            ->select('produk_id', DB::raw('SUM(jumlah) as total_stok'))
            ->groupBy('produk_id')
            ->orderBy('total_stok', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard.bos', compact(
            'totalProduk',
            'totalKategori', 
            'totalGudang',
            'totalKaryawan',
            'lowStockProducts',
            'monthlySales',
            'topProducts'
        ));
    }
    
    public function karyawan()
    {
        $user = auth()->user();
        $gudang = $user->gudang;
        
        // Get products in user's warehouse
        $products = StokGudang::with(['produk.kategori'])
            ->where('gudang_id', $user->gudang_id)
            ->get();
        
        // Get recent transactions
        $recentTransactions = ProdukKeluar::with(['produk.kategori'])
            ->where('gudang_id', $user->gudang_id)
            ->orderBy('tanggal_keluar', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard.karyawan', compact('user', 'gudang', 'products', 'recentTransactions'));
    }
}

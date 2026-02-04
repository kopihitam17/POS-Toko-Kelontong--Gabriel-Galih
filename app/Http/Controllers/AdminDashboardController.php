<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Transaksi;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data master
        $ringkasan = [
            'produk'     => Produk::count(),
            'kategori'   => Kategori::count(),
            'user'       => User::whereIn('role', ['kasir', 'manajemen'])->count(),
            'stok_habis' => Produk::where('stok', '<=', 0)->count(),
        ];

        // Produk dengan stok menipis (misalnya <= 5) — eager load kategori untuk kemungkinan penggunaan di view
        $stokMenipis = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->take(10)
            ->get();

        // Aktivitas/Log fungsional — fallback ke transaksi terakhir jika tabel Aktivitas tidak ada
        if (class_exists(\App\Models\Aktivitas::class)) {
            $aktivitasKasir = Aktivitas::with('user')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        } else {
            $aktivitasKasir = Transaksi::with('kasir')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($trx) {
                    return (object) [
                        'user'       => $trx->kasir,
                        'aksi'       => "Mencatat transaksi #{$trx->kode_transaksi} (Rp " . number_format($trx->total, 0, ',', '.') . ")",
                        'created_at' => $trx->created_at,
                    ];
                });
        }

        // Data penjualan per kategori untuk pie chart (bulan berjalan)
        $now = Carbon::now();
        $penjualanPerKategori = Transaksi::join('detail_transaksis', 'transaksis.id_transaksi', '=', 'detail_transaksis.id_transaksi')
            ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id_produk')
            ->join('kategoris', 'produks.id_kategori', '=', 'kategoris.id_kategori')
            ->selectRaw('kategoris.nama_kategori, SUM(detail_transaksis.kuantitas) as total')
            ->whereYear('transaksis.created_at', $now->year)
            ->whereMonth('transaksis.created_at', $now->month)
            ->groupBy('kategoris.nama_kategori')
            ->orderByDesc('total')
            ->get();

        // Kirim semua variabel ke view
        return view('admin.dashboard', compact(
            'ringkasan',
            'stokMenipis',
            'aktivitasKasir',
            'penjualanPerKategori'
        ));
    }
}

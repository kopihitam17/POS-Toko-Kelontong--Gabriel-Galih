<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class AnalisisController extends Controller
{
    public function index()
    {
         $kategoriList = Kategori::all();

    $statistik = $kategoriList->flatMap(function ($kategori) {
        $produks = Produk::where('id_kategori', $kategori->id_kategori)
            ->withSum(['detailTransaksis as total_terjual' => function ($sub) {
                $sub->whereHas('transaksi', function ($trx) {
                    $trx->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                });
            }], 'kuantitas')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        return $produks->map(function ($produk) use ($kategori) {
            return (object)[
                'id_produk'     => $produk->id_produk,
                'nama_produk'   => $produk->nama_produk,
                'kategori'      => $kategori->nama_kategori,
                'total_terjual' => (int) ($produk->total_terjual ?? 0),
            ];
        });
    });
    return view('pemilik.analisis', compact('statistik', 'kategoriList'));
    }

    public function decisionTree($id_produk)
    {
        $produk = Produk::with('kategori')->findOrFail($id_produk);
        $totalTerjual = DetailTransaksi::where('id_produk', $id_produk)
            ->whereMonth('created_at', now()->month)
            ->sum('kuantitas');

        $avgHarga = DetailTransaksi::where('id_produk', $id_produk)
            ->avg('harga_satuan');

        $tree = [
            "name" => "Produk: {$produk->nama_produk} ({$produk->kategori->nama_kategori})",
            "children" => [
                [
                    "name" => "Ada transaksi bulan ini?",
                    "children" => $totalTerjual > 0
                        ? [
                            [
                                "name" => "Ya",
                                "children" => [
                                    [
                                        "name" => "Total Terjual = {$totalTerjual}",
                                        "children" => [
                                            $totalTerjual >= 20
                                                ? ["name" => "Status: Laris"]
                                                : ["name" => "Status: Tidak Laris"]
                                        ]
                                    ],
                                    $avgHarga
                                        ? ["name" => "Segmen Harga: " . ($avgHarga >= 15000 ? "Mahal" : "Murah") . " (Rp " . number_format($avgHarga, 0, ',', '.') . ")"]
                                        : ["name" => "Harga tidak tersedia"]
                                ]
                            ]
                        ]
                        : [
                            ["name" => "Tidak", "children" => [
                                ["name" => "Status: Tidak Laris"]
                            ]]
                        ]
                ]
            ]
        ];
        return response()->json($tree);
    }
}

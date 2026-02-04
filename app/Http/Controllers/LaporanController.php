<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Kategori;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'ringkasan');
        $tanggal = $request->get('tanggal', now()->toDateString());
        $tipe = $request->get('tipe', 'harian');

        // default aman untuk Blade
        $ringkasan = [
            'total_penjualan' => 0,
            'jumlah_transaksi' => 0,
            'produk_terjual' => 0,
        ];
        $produk = collect();
        $kategori = collect();
        $transaksi = collect();
        $stokMenipis = collect();
        $produkAll = collect();
        $labelPeriode = '';

        if ($tab === 'ringkasan') {
            // Dapatkan query dasar untuk transaksi & detail sesuai filter
            [$queryTransaksi, $queryDetail, $labelPeriode] = $this->buildFilterQuery($tipe, $tanggal);

            // ringkasan
            $ringkasan = [
                'total_penjualan' => $queryTransaksi->sum('total'),
                'jumlah_transaksi' => $queryTransaksi->count(),
                'produk_terjual' => $queryDetail->sum('kuantitas'),
            ];

            // --- Hitung total terjual per produk (dengan clone query detail) ---
            $productTotals = (clone $queryDetail)
                ->select('id_produk', DB::raw('SUM(kuantitas) as total_terjual'))
                ->groupBy('id_produk')
                ->pluck('total_terjual', 'id_produk'); // [id_produk => total_terjual]

            // --- Hitung total terjual per kategori (join ke tabel produk) ---
            $categoryTotals = (clone $queryDetail)
                ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id_produk')
                ->select('produks.id_kategori', DB::raw('SUM(kuantitas) as total_terjual'))
                ->groupBy('produks.id_kategori')
                ->pluck('total_terjual', 'produks.id_kategori'); // [id_kategori => total_terjual]

            // Ambil produk, lalu gabungkan total terjual per produk (bentuk array supaya @json di Blade konsisten)
            $produkRaw = Produk::select('id_produk', 'nama_produk', 'stok', 'id_kategori')->get();
            $produk = $produkRaw->map(function ($p) use ($productTotals) {
                return [
                    'id' => $p->id_produk,
                    'id_kategori' => $p->id_kategori,
                    'nama_produk' => $p->nama_produk,
                    'stok' => $p->stok,
                    'total_terjual' => (int) ($productTotals[$p->id_produk] ?? 0),
                ];
            });

            // Ambil kategori, lalu gabungkan total terjual per kategori
            $kategoriRaw = Kategori::select('id_kategori', 'nama_kategori')->get();
            $kategori = $kategoriRaw->map(function ($k) use ($categoryTotals) {
                return [
                    'id' => $k->id_kategori,
                    'nama_kategori' => $k->nama_kategori,
                    'total_terjual' => (int) ($categoryTotals[$k->id_kategori] ?? 0),
                ];
            });

            // transaksi terakhir (10)
            $transaksi = $queryTransaksi->with('kasir')->latest()->take(10)->get();
        }

        if ($tab === 'stok') {
            $stokMenipis = Produk::where('stok', '<=', 5)
                ->orderBy('stok', 'asc')
                ->get();

            $produkAll = Produk::orderBy('nama_produk')->get();
        }

        return view('pemilik.dashboard', compact(
            'tab',
            'ringkasan',
            'produk',
            'kategori',
            'transaksi',
            'stokMenipis',
            'produkAll',
            'tanggal',
            'tipe',
            'labelPeriode'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tanggal = $request->query('tanggal', now()->toDateString());
        $tipe = $request->query('tipe', 'harian');

        [$queryTransaksi, $queryDetail, $labelPeriode] = $this->buildFilterQuery($tipe, $tanggal);

        $ringkasan = [
            'total_penjualan' => $queryTransaksi->sum('total'),
            'jumlah_transaksi' => $queryTransaksi->count(),
            'produk_terjual' => $queryDetail->sum('kuantitas'),
        ];

        $transaksi = $queryTransaksi->with('kasir')->get();

        $pdf = Pdf::loadView('pemilik.laporan.pdf', [
            'tanggal' => $tanggal,
            'ringkasan' => $ringkasan,
            'transaksi' => $transaksi,
            'labelPeriode' => $labelPeriode,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("laporan-{$tanggal}.pdf");
    }

    private function buildFilterQuery(string $tipe, string $tanggal): array
    {
        $queryTransaksi = Transaksi::query();
        $queryDetail = DetailTransaksi::query();
        $carbon = Carbon::parse($tanggal);
        $label = '';

        if ($tipe === 'harian') {
            $queryTransaksi->whereDate('created_at', $carbon->toDateString());
            $queryDetail->whereHas('transaksi', fn($q) => $q->whereDate('created_at', $carbon->toDateString()));
            $label = $carbon->isoFormat('D MMMM Y');
        } elseif ($tipe === 'bulanan') {
            $queryTransaksi->whereYear('created_at', $carbon->year)
                           ->whereMonth('created_at', $carbon->month);
            $queryDetail->whereHas('transaksi', fn($q) =>
                $q->whereYear('created_at', $carbon->year)
                  ->whereMonth('created_at', $carbon->month)
            );
            $label = $carbon->isoFormat('MMMM Y');
        }

        return [$queryTransaksi, $queryDetail, $label];
    }
}

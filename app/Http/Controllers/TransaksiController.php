<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $produkList = Produk::all();
        $detailList = session('cart', []);
        $total = collect($detailList)->sum('subtotal');

        return view('kasir.dashboard', [
            'produkList' => $produkList,
            'detailList' => $detailList,
            'total' => $total
        ]);
    }

    public function tambahItem(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produks,id_produk',
            'kuantitas' => 'required|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        $qty = $request->kuantitas;
        $subtotal = $produk->harga * $qty;

        $cart = session()->get('cart', []);
        $cart[] = [
            'id_produk' => $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'kuantitas' => $qty,
            'harga_satuan' => $produk->harga,
            'subtotal' => $subtotal,
        ];

        session(['cart' => $cart]);
        return redirect()->route('kasir.dashboard.index')->with('success', 'Produk ditambahkan ke transaksi!');
    }

    public function hapusItem($index)
    {
        $cart = session('cart', []);
        unset($cart[$index]);
        session(['cart' => array_values($cart)]);
        return redirect()->route('kasir.dashboard.index')->with('success', 'Produk dihapus.');
    }

   public function simpanTransaksi(Request $request)
    {
        $request->validate([
            'bayar' => 'required|numeric|min:0',
            'metode_bayar' => 'required|in:tunai,qris,debit,ewallet'
        ]);

        $cart = collect(session('cart', []));
        if ($cart->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada produk dalam transaksi.'
            ], 400);
        }

        $total = $cart->sum('subtotal');
        $bayar = $request->bayar;
        $kembalian = $bayar - $total;

        DB::beginTransaction();
        try {
            \Log::debug('User ID:', ['id' => Auth::id()]);

            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX' . now()->format('YmdHis'),
                'id_user' => Auth::id(),
                'nama_kasir' => Auth::user()->name,
                'metode_bayar' => $request->metode_bayar,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
            ]);

            foreach ($cart as $item) {
                $produk = Produk::findOrFail($item['id_produk']);
                if ($produk->stok < $item['kuantitas']) {
                    throw new \Exception("Stok produk {$produk->nama_produk} tidak mencukupi.");
                }

                // Kurangi stok produk
                $produk->stok -= $item['kuantitas'];
                $produk->save();

                // Simpan detail transaksi
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item['id_produk'],
                    'kuantitas' => $item['kuantitas'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();
            session()->forget('cart');

            $struk = [
                'kode_transaksi' => $transaksi->kode_transaksi,
                'tanggal' => now()->format('d-m-Y H:i'),
                'nama_kasir' => Auth::user()->name,
                'metode_bayar' => $request->metode_bayar,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'items' => $cart->toArray(),
            ];

            session()->flash('transaksi', $struk);

            return response()->json([
                'success' => true,
                'transaksi' => [
                    'kode_transaksi' => $transaksi->kode_transaksi,
                    'tanggal' => $transaksi->created_at->format('Y-m-d H:i:s'),
                    'metode_bayar' => $transaksi->metode_bayar,
                    'total' => $transaksi->total,
                    'bayar' => $transaksi->bayar,
                    'kembalian' => $transaksi->kembalian,
                    'items' => $cart->map(function ($item) {
                        return [
                            'nama_produk' => $item['nama_produk'],
                            'kuantitas' => $item['kuantitas'],
                            'harga_satuan' => $item['harga_satuan'],
                            'subtotal' => $item['subtotal'],
                        ];
                    }),
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}

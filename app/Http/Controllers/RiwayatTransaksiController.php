<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;

class RiwayatTransaksiController extends Controller
{
    // Semua role (admin & kasir) bisa akses
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal') ?? Carbon::today()->toDateString();
            
        \Log::debug('Tanggal filter: ' . $tanggal);
        $transaksis = Transaksi::with('detailTransaksis.produk', 'kasir')
            ->whereDate('created_at', $tanggal)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.riwayat', [ // view bisa dibedakan jika perlu
            'transaksis' => $transaksis,
            'tanggal_terpilih' => $tanggal,
        ]);
    }

    // Semua role bisa akses
    public function detail($id_transaksi)
    {
        $transaksi = Transaksi::with(['detailTransaksis.produk', 'kasir'])
            ->findOrFail($id_transaksi);

        return response()->json([
            'success' => true,
            'data' => $transaksi
        ]);
    }

    // ==============================
    // Admin-only
    // ==============================
    public function updateTransaksi(Request $request, $id_transaksi)
    {
        // Cegah non-admin
        if (auth()->user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'total'        => 'required|numeric|min:0',
            'bayar'        => 'required|numeric|min:0',
            'kembalian'    => 'required|numeric|min:0',
            'metode_bayar' => 'required|string|max:50',
        ]);

        $transaksi = Transaksi::findOrFail($id_transaksi);
        $transaksi->update($request->only(['total', 'bayar', 'kembalian', 'metode_bayar']));

        return response()->json(['success' => true]);
    }

    public function destroy($id_transaksi)
    {
        // Cegah non-admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $transaksi = Transaksi::findOrFail($id_transaksi);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus.');
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
        // Logika Switch-Case: Menentukan label jenis transaksi
    private function labelJenis($jenis)
    {
        switch ($jenis) {
            case 'pemasukan':
                return '💰 Pemasukan';
            case 'pengeluaran':
                return '💸 Pengeluaran';
            default:
                return '❓ Tidak Diketahui';
        }
    }
    public function index()
    {
        $transaksis = Transaksi::with('kategori')->latest()->get();
        $kategoris = Kategori::all();
        return view('transaksi.index', compact('transaksis','kategoris'));
    }

    public function store(Request $request)
    {
        // LOGIKA 3: validasi if-then
        $request->validate([
            'judul'=>'required',
            'jumlah'=>'required|numeric|min:1',
            'jenis'=>'required',
            'kategori_id'=>'required',
            'tanggal'=>'required|date',
        ]);

        if ($request->jumlah <= 0) {
            return back()->with('error','Jumlah harus lebih dari 0!');
        }

        Transaksi::create($request->all());
        return back()->with('success','Transaksi berhasil ditambah!');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return back()->with('success','Transaksi dihapus!');
    }
}
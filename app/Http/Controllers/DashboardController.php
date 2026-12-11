<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pemasukan = Transaksi::where('jenis','pemasukan')->sum('jumlah');
        $pengeluaran = Transaksi::where('jenis','pengeluaran')->sum('jumlah');
        $saldo = $pemasukan - $pengeluaran;

        // LOGIKA 2: if-then buat status keuangan
        if ($saldo > 0) {
            $status = 'Sehat, saldo kamu masih plus! 💰';
            $warna = 'success';
        } elseif ($saldo == 0) {
            $status = 'Pas-pasan, pemasukan = pengeluaran';
            $warna = 'warning';
        } else {
            $status = 'Waduh, kamu boros! Saldo minus!';
            $warna = 'danger';
        }

        $transaksiTerbaru = Transaksi::with('kategori')->latest()->take(5)->get();
        $kategoris = Kategori::all();

        return view('dashboard', compact('pemasukan','pengeluaran','saldo','status','warna','transaksiTerbaru','kategoris'));
    }
}
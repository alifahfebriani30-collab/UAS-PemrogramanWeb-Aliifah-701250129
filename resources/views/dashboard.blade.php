<!DOCTYPE html>
<html>
<head>
<title>Keuangan Pribadi - Aliifah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
<div class="container"><a class="navbar-brand" href="/">💰 Keuangan Pribadi - Aliifah (701250129)</a>
<div><a href="/" class="btn btn-light btn-sm">Dashboard</a> <a href="/transaksi" class="btn btn-light btn-sm">Transaksi</a> <a href="/kategori" class="btn btn-light btn-sm">Kategori</a></div></div>
</nav>
<div class="container">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<h3>Halo, Aliifah! 👋</h3>
<div class="alert alert-{{ $warna }}">Status: {{ $status }}</div>
<div class="row mb-4">
<div class="col"><div class="card bg-success text-white p-3"><h5>Pemasukan</h5><h3>Rp {{ number_format($pemasukan,0,',','.') }}</h3></div></div>
<div class="col"><div class="card bg-danger text-white p-3"><h5>Pengeluaran</h5><h3>Rp {{ number_format($pengeluaran,0,',','.') }}</h3></div></div>
<div class="col"><div class="card bg-primary text-white p-3"><h5>Saldo</h5><h3>Rp {{ number_format($saldo,0,',','.') }}</h3></div></div>
</div>

<h5>Transaksi Terbaru</h5>
<table class="table table-striped bg-white">
<tr><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Jenis</th><th>Jumlah</th></tr>
@forelse($transaksiTerbaru as $t)
<tr><td>{{ $t->tanggal }}</td><td>{{ $t->judul }}</td><td>{{ $t->kategori->nama ?? '-' }}</td><td>{{ $t->jenis }}</td><td>Rp {{ number_format($t->jumlah,0,',','.') }}</td></tr>
@empty
<tr><td colspan="5" class="text-center">Belum ada transaksi, yuk tambah dulu!</td></tr>
@endforelse
</table>

<h5 class="mt-4">Laporan 12 Bulan (Perulangan FOR)</h5>
<div class="row">
@for($i=1; $i<=12; $i++)
<div class="col-2 mb-2"><div class="card p-2 text-center">Bulan {{ $i }}<br><small>Target: Rp {{ number_format($i*100000,0,',','.') }}</small></div></div>
@endfor
</div>
</div>
</body>
</html>
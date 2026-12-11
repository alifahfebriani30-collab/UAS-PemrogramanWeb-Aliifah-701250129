<!DOCTYPE html><html><head><title>Transaksi</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4"><div class="container"><a class="navbar-brand" href="/">💰 Keuangan Pribadi - Aliifah</a><div><a href="/" class="btn btn-light btn-sm">Dashboard</a> <a href="/transaksi" class="btn btn-light btn-sm">Transaksi</a> <a href="/kategori" class="btn btn-light btn-sm">Kategori</a></div></div></nav>
<div class="container">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card p-3 mb-4"><h5>Tambah Transaksi Baru</h5>
<form method="POST" action="/transaksi">@csrf
<div class="row">
<div class="col"><input name="judul" class="form-control" placeholder="Judul, contoh: Gaji Bulanan" required></div>
<div class="col"><input name="jumlah" type="number" class="form-control" placeholder="Jumlah Rp" required></div>
<div class="col"><select name="jenis" class="form-control" required><option value="pemasukan">Pemasukan</option><option value="pengeluaran">Pengeluaran</option></select></div>
</div><div class="row mt-2">
<div class="col"><select name="kategori_id" class="form-control" required><option value="">-- Pilih Kategori --</option>@foreach($kategoris as $k)<option value="{{ $k->id }}">{{ $k->nama }} - {{ $k->jenis }}</option>@endforeach</select></div>
<div class="col"><input name="tanggal" type="date" class="form-control" required></div>
<div class="col"><input name="keterangan" class="form-control" placeholder="Keterangan"></div>
<div class="col"><button class="btn btn-primary w-100">Simpan</button></div>
</div></form></div>
<h5>Daftar Transaksi (Perulangan FOREACH)</h5>
<table class="table table-striped bg-white"><tr><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Jenis</th><th>Jumlah</th><th>Aksi</th></tr>
@foreach($transaksis as $t)<tr><td>{{ $t->tanggal }}</td><td>{{ $t->judul }}</td><td>{{ $t->kategori->nama ?? '-' }}</td><td><span class="badge bg-{{ $t->jenis=='pemasukan'?'success':'danger' }}">{{ $t->jenis }}</span></td><td>Rp {{ number_format($t->jumlah,0,',','.') }}</td><td><form method="POST" action="/transaksi/{{ $t->id }}" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@endforeach
</table></div></body></html>
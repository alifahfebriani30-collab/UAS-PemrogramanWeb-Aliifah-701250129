<!DOCTYPE html><html><head><title>Kategori</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4"><div class="container"><a class="navbar-brand" href="/">💰 Keuangan Pribadi - Aliifah</a><div><a href="/" class="btn btn-light btn-sm">Dashboard</a> <a href="/transaksi" class="btn btn-light btn-sm">Transaksi</a> <a href="/kategori" class="btn btn-light btn-sm">Kategori</a></div></div></nav>
<div class="container">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card p-3 mb-4"><h5>Tambah Kategori Baru</h5>
<form method="POST" action="/kategori">@csrf
<div class="row"><div class="col"><input name="nama" class="form-control" placeholder="Nama Kategori, contoh: Gaji" required></div>
<div class="col"><select name="jenis" class="form-control"><option value="pemasukan">Pemasukan</option><option value="pengeluaran">Pengeluaran</option></select></div>
<div class="col"><input name="icon" class="form-control" placeholder="Icon, contoh: 💰"></div>
<div class="col"><button class="btn btn-primary w-100">Simpan</button></div></div></form></div>
<h5>Daftar Kategori</h5>
<table class="table table-striped bg-white"><tr><th>Icon</th><th>Nama</th><th>Jenis</th><th>Aksi</th></tr>
@foreach($kategoris as $k)<tr><td>{{ $k->icon }}</td><td>{{ $k->nama }}</td><td>{{ $k->jenis }}</td><td><form method="POST" action="/kategori/{{ $k->id }}" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@endforeach
</table></div></body></html>
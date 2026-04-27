@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
<h4>Detail Alat</h4>

<table class="table">
<tr><th>Nama</th><td>{{ $alat->namaAlat }}</td></tr>
<tr><th>Kategori</th><td>{{ $alat->namaKategori }}</td></tr>
<tr><th>Merk</th><td>{{ $alat->namaMerk }}</td></tr>
<tr><th>Kondisi</th><td>{{ $alat->namaKondisi }}</td></tr>
<tr><th>Harga</th><td>Rp {{ number_format($alat->harga_sewa) }}</td></tr>
<tr><th>Stok</th><td>{{ $alat->stok }}</td></tr>
<tr><th>Deskripsi</th><td>{{ $alat->deskripsi }}</td></tr>
</table>

<a href="{{ route('user.master.alat.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
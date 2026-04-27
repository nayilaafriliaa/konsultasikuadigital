@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
<h4>Data Alat</h4>

<a href="{{ route('user.master.alat.create') }}" class="btn btn-primary mb-3">
    + Tambah Alat
</a>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Nama</th>
<th>Kategori</th>
<th>Merk</th>
<th>Kondisi</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
@foreach($alat as $a)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $a->namaAlat }}</td>
<td>{{ $a->namaKategori }}</td>
<td>{{ $a->namaMerk }}</td>
<td>{{ $a->namaKondisi }}</td>
<td>{{ $a->stok }}</td>
<td>
<a href="{{ route('user.master.alat.show',$a->id) }}" class="btn btn-info btn-sm">Detail</a>
<a href="{{ route('user.master.alat.edit',$a->id) }}" class="btn btn-warning btn-sm">Edit</a>
<form action="{{ route('user.master.alat.destroy',$a->id) }}" method="POST" class="d-inline">
@csrf @method('DELETE')
<button onclick="return confirm('Hapus?')" class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
@endsection
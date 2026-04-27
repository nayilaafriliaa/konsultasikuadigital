@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Data Kategori</h4>

    <a href="{{ route('user.master.kategori.create') }}" class="btn btn-primary mb-3">
        + Tambah Kategori
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->namaKategori }}</td>
                        <td>
                            <a href="{{ route('user.master.kategori.show',$item->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('user.master.kategori.edit',$item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('user.master.kategori.destroy',$item->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if ($kategori->count() == 0)
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Data kategori kosong
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
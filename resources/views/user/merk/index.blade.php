@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Data Merk</h4>

    <a href="{{ route('user.master.merk.create') }}" class="btn btn-primary mb-3">
        + Tambah Merk
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Merk</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($merk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->namaMerk }}</td>
                        <td>
                            <a href="{{ route('user.master.merk.show',$item->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('user.master.merk.edit',$item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('user.master.merk.destroy',$item->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus data?')"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Data merk kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@extends('layouts.appuser')

@section('content')
<div class="content p-2">
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between mb-3">
            <h4>Data Penyewa</h4>
            <a href="{{ route('user.master.penyewa.create') }}" class="btn btn-primary btn-sm">
                + Tambah Penyewa
            </a>
        </div>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penyewa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->username }}</td>
                            <td>{{ $item->noHp }}</td>
                            <td>{{ $item->alamat ?? '-' }}</td>
                            <td>
                                <a href="{{ route('user.master.penyewa.show', $item->id) }}"
                                   class="btn btn-info btn-sm">Detail</a>

                                <a href="{{ route('user.master.penyewa.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('user.master.penyewa.destroy', $item->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus data penyewa?')"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Data penyewa masih kosong
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
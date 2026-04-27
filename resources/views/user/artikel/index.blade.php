@extends('layouts.appuser')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Artikel</h4>
        <a href="{{ route('user.artikel.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    {{-- pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- pesan error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul</th>
                        <th width="15%">Gambar</th>
                        <th width="15%">Tanggal</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($artikels as $artikel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $artikel->judul }}</td>

                        {{-- KOLOM GAMBAR --}}
                        <td class="text-center">
                            @if($artikel->gambar)
                                <img
                                    src="{{ asset('uploads/artikel/'.$artikel->gambar) }}"
                                    width="90"
                                    height="60"
                                    class="img-thumbnail"
                                    style="object-fit:cover"
                                >
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>{{ $artikel->created_at->format('d-m-Y') }}</td>

                        <td>
                            <a href="{{ route('user.artikel.show', $artikel->id) }}" 
                               class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('user.artikel.edit', $artikel->id) }}" 
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('user.artikel.destroy', $artikel->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus artikel?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Data kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
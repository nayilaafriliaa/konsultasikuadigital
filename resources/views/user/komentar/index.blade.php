@extends('layouts.appuser')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h4>Data Komentar</h4>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Artikel</th>
                        <th>Pengirim</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($komentar as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->artikel->judul ?? '-' }}</td>
                        <td>
                            {{ $item->user->nama ?? $item->penyewa->nama ?? 'Anonim' }}
                        </td>
                        <td>{{ Str::limit($item->isi, 60) }}</td>
                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('user.komentar.show', $item->id) }}"
                               class="btn btn-info btn-sm">Detail</a>

                            <a href="{{ route('user.komentar.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">Balas</a>

                            <form action="{{ route('user.komentar.destroy', $item->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus komentar?')"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada komentar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
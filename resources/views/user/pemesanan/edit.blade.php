@extends('layouts.appuser')

@section('title', 'Edit Pemesanan')

@section('content')
<div class="content-header">
    <h4>Edit Pemesanan</h4>
</div>

<div class="content">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('user.master.pemesanan.update', $pemesanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Penyewa</label>
                    <select name="penyewa_id" class="form-control" required>
                        @foreach($penyewa as $item)
                            <option value="{{ $item->id }}" @if($item->id == $pemesanan->penyewa_id) selected @endif>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Alat</label>
                    <select name="alat_id" class="form-control" required>
                        @foreach($alat as $item)
                            <option value="{{ $item->id }}" @if($item->id == $pemesanan->alat_id) selected @endif>
                                {{ $item->namaAlat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pesan</label>
                    <input type="date" name="tanggal_pesan" class="form-control" value="{{ $pemesanan->tanggal_pesan }}" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" value="{{ $pemesanan->tanggal_kembali }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('user.master.pemesanan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
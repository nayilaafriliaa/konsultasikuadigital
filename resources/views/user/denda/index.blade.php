@extends('layouts.appuser')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">⚠️ Data Denda</h4>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Jenis Denda</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($denda as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->jenisDenda }}</td>
                            <td>Rp {{ number_format($row->nominal,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Belum ada data denda
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="card-title mb-0">Data Mata Kuliah (dari Database)</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nama Mata Kuliah</th>
                            <th scope="col">Jumlah SKS</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataUts as $item)
                            <tr>
                                <td>{{ $item->Uts_Id }}</td>
                                <td>{{ $item->nama_matkul }}</td>
                                <td>{{ $item->jumlah_sks }}</td>
                                <td>{{ $item->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('uts.index') }}" class="btn btn-primary mt-3">&laquo; Kembali ke Menu Utama</a>
        </div>
    </div>
@endsection

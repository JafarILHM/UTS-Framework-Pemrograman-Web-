@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Menu uts pemrograman web</h2>
            <p>Ini adalah halaman detail untuk UTS Pemrograman Web.</p>
            <a href="{{ route('uts.index') }}" class="btn btn-primary mt-3">&laquo; Kembali ke Menu Utama</a>
        </div>
    </div>
@endsection

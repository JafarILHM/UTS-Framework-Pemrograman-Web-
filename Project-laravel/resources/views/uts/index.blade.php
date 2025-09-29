{{-- Menggunakan layout utama dari layouts.app --}}
@extends('layouts.app')

{{-- Mendefinisikan konten untuk 'slot' content --}}
@section('content')
    <h2>Halaman Utama UTS</h2>
    <p>Silakan pilih salah satu menu di bawah ini:</p>
    <ul>
        <li><a href="{{ route('uts.pemrograman-web') }}">Menu uts pemrograman web</a></li>
        <li><a href="{{ route('uts.database') }}">Menu uts database</a></li>
    </ul>
@endsection

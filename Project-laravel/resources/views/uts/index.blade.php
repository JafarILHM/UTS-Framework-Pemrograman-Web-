@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Halaman Utama UTS</h2>
        </div>
        <div class="card-body">
            <p class="card-text">Silakan pilih salah satu menu di bawah ini untuk melihat detail:</p>
            <div class="list-group">
                <a href="{{ route('uts.pemrograman-web') }}" class="list-group-item list-group-item-action">
                    Menu UTS Pemrograman Web
                </a>
                <a href="{{ route('uts.database') }}" class="list-group-item list-group-item-action">
                    Menu UTS Database
                </a>
            </div>
        </div>
    </div>
@endsection

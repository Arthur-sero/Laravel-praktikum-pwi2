@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-header">
        Daftar Mahasiswa
    </div>

    <div class="card-body">
        <h1>Daftar Nama Mahasiswa</h1>
    
    <ul>
        @foreach($mahasiswa as $mhs)
            <li>{{ $mhs }}</li>
        @endforeach
    </ul>
    </div>
</div>
@endsection
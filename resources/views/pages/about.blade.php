@extends('layouts.master')

@section('content')
		<h1><b>Selamat Datang di halaman About </b></h1>
        <div class="border rounded p-2 mt-3">
        Selamat datang {{ $nama }}, dari kelas {{ $kelas }} dengan nim {{ $nim }}
        </div>

@endsection
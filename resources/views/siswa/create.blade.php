@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')

<h2>Tambah Data Siswa</h2>

@include('siswa.form', [
    'action' => route('siswa.store'),
    'method' => 'POST',
    'data' => null
])

@endsection

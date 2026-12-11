@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')

<h2>Edit Data Siswa</h2>

@include('siswa.form', [
    'action' => route('siswa.update', $siswa->id),
    'method' => 'PUT',
    'data' => $siswa
])

@endsection

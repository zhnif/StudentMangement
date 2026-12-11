@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')

<div class="card">

    <h2>Detail Siswa</h2>

    <p><b>Nomor Induk:</b> {{ $siswa->nomor_induk }}</p>
    <p><b>Nama:</b> {{ $siswa->nama_lengkap }}</p>
    <p><b>Jenis Kelamin:</b> {{ $siswa->jenis_kelamin }}</p>
    <p><b>Tempat Lahir:</b> {{ $siswa->tempat_lahir }}</p>
    <p><b>Tanggal Lahir:</b> {{ $siswa->tanggal_lahir }}</p>
    <p><b>Alamat:</b> {{ $siswa->alamat }}</p>
    <p><b>Telepon:</b> {{ $siswa->nomor_telepon }}</p>
    <p><b>Email:</b> {{ $siswa->email }}</p>

    <a href="{{ route('siswa.index') }}"
       class="btn secondary">
        Kembali
    </a>

    <a href="{{ route('siswa.edit', $siswa->id) }}"
       class="btn primary">
        Edit
    </a>

</div>

@endsection


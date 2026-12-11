
@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

<div class="card">
    <h2>Manajemen Data Siswa</h2>
    <p>Kelola seluruh informasi data siswa.</p>

    <a href="{{ route('siswa.create') }}"
       class="btn primary">
        + Tambah Siswa
    </a>
</div>

<div class="card">

    <form action="{{ route('siswa.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Cari nama atau nomor induk..."
            value="{{ $search }}"
        >

        <button class="btn primary">
            Cari
        </button>

        <a href="{{ route('siswa.index') }}"
           class="btn secondary">
            Reset
        </a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Induk</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswa as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor_induk }}</td>
                        <td>{{ $item->nama_lengkap }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            <a href="{{ route('siswa.show', $item->id) }}"
                               class="btn success">
                                Detail
                            </a>

                            <a href="{{ route('siswa.edit', $item->id) }}"
                               class="btn primary">
                                Edit
                            </a>

                            <form action="{{ route('siswa.destroy', $item->id) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Hapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px">
        {{ $siswa->links() }}
    </div>

</div>

@endsection

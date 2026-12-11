
@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')

<div class="glass card">
    <p style="color:#0F766E;font-weight:700;font-size:12px">
        OVERVIEW / STUDENT DATABASE
    </p>

    <h2 style="margin-top:12px">
        Student Management
    </h2>

    <p>
        Kelola informasi siswa dalam satu dashboard.
    </p>

    <div style="margin-top:22px">
        <a href="{{ route('siswa.create') }}"
           class="btn primary">
            + Tambah Siswa
        </a>
    </div>
</div>

<div class="glass card" id="database">
    <h2>Data Siswa</h2>

    <p style="margin-bottom:20px">
        Daftar seluruh siswa yang terdaftar.
    </p>

    <form action="{{ route('siswa.index') }}"
          method="GET"
          style="display:flex;gap:10px;flex-wrap:wrap">

        <input
            type="text"
            name="search"
            placeholder="Cari nama atau nomor induk..."
            value="{{ $search }}"
            style="flex:1;min-width:180px;margin:0"
        >

        <button class="btn primary">
            Cari
        </button>

        <a href="{{ route('siswa.index') }}"
           class="btn secondary">
            Reset
        </a>
    </form>

    <div class="table-wrap" style="margin-top:22px">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Induk</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswa as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor_induk }}</td>
                        <td>
                            <strong>{{ $item->nama_lengkap }}</strong>
                        </td>
                        <td>{{ $item->email }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('siswa.show', $item->id) }}"
                                   class="btn success">
                                    Detail
                                </a>

                                <a href="{{ route('siswa.edit', $item->id) }}"
                                   class="btn primary">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('siswa.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus data siswa?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="text-align:center;padding:35px">
                            Belum ada data siswa.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $siswa->links() }}
    </div>

</div>

@endsection


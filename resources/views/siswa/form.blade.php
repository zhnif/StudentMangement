
<div class="card">

    <form action="{{ $action }}" method="POST">

        @csrf

        @if($method === 'PUT')
            @method('PUT')
        @endif

        <label>Nomor Induk</label>
        <input type="number" name="nomor_induk"
            value="{{ old('nomor_induk', $data->nomor_induk ?? '') }}">
        @error('nomor_induk')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
            value="{{ old('nama_lengkap', $data->nama_lengkap ?? '') }}">
        @error('nama_lengkap')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki"
                @selected(old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'Laki-laki')>
                Laki-laki
            </option>
            <option value="Perempuan"
                @selected(old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'Perempuan')>
                Perempuan
            </option>
        </select>

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir"
            value="{{ old('tempat_lahir', $data->tempat_lahir ?? '') }}">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir"
            value="{{ old('tanggal_lahir', $data->tanggal_lahir ?? '') }}">

        <label>Alamat</label>
        <textarea name="alamat">{{ old('alamat', $data->alamat ?? '') }}</textarea>

        <label>Nomor Telepon</label>
        <input type="number" name="nomor_telepon"
            value="{{ old('nomor_telepon', $data->nomor_telepon ?? '') }}">

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $data->email ?? '') }}">

        <button class="btn primary">
            Simpan Data
        </button>

        <a href="{{ route('siswa.index') }}"
           class="btn secondary">
            Kembali
        </a>

    </form>
</div>

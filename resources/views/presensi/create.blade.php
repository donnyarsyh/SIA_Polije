<form action="{{ route('presensi.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label>Pilih Mahasiswa</label>
        <select name="NIM" class="w-full p-2 border rounded" required>
            @foreach($mahasiswas as $mhs)
                <option value="{{ $mhs->NIM }}">{{ $mhs->NIM }} - {{ $mhs->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label>Pilih Mata Kuliah</label>
        <select name="Kode_mk" class="form-control" required>
            @foreach($matakuliahs as $mk)
                <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }} ({{ $mk->sks }} SKS)</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label>Tanggal Kuliah</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>

    <div class="mb-4">
        <label>Status</label>
        <select name="status_kehadiran" class="form-control">
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
        </select>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Simpan Data</button>
</form>
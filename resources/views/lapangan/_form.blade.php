<div class="form-grid">
    <div class="form-field">
        <label for="nama">Nama Lapangan</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Lapangan Futsal A" value="{{ old('nama', $lapangan->nama ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="jenis_permukaan">Jenis Permukaan</label>
        <input type="text" id="jenis_permukaan" name="jenis_permukaan" placeholder="Contoh: Rumput Sintetis" value="{{ old('jenis_permukaan', $lapangan->jenis_permukaan ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="ukuran">Ukuran</label>
        <input type="text" id="ukuran" name="ukuran" placeholder="Contoh: Ukuran Standar" value="{{ old('ukuran', $lapangan->ukuran ?? 'Ukuran Standar') }}" required>
    </div>

    <div class="form-field">
        <label for="status">Status</label>
        @php
            $selectedStatus = old('status', $lapangan->status ?? 'Tersedia');
        @endphp
        <select id="status" name="status">
            <option value="Tersedia" {{ $selectedStatus === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="Digunakan" {{ $selectedStatus === 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
            <option value="Perawatan" {{ $selectedStatus === 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
        </select>
    </div>

    <div class="form-field">
        <label for="tarif_per_jam">Tarif per Jam (Rp)</label>
        <input type="number" id="tarif_per_jam" name="tarif_per_jam" min="0" placeholder="150000" value="{{ old('tarif_per_jam', $lapangan->tarif_per_jam ?? '') }}" required>
    </div>
</div>

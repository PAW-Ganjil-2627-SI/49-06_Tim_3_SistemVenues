<div class="form-grid">
    <div class="form-field">
        <label for="nama">Nama Instruktur</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Hanif" value="{{ old('nama', $instruktur->nama ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="lisensi">Nomor Lisensi</label>
        <input type="text" id="lisensi" name="lisensi" placeholder="Contoh: INT-123" value="{{ old('lisensi', $instruktur->lisensi ?? '') }}">
    </div>

    <div class="form-field">
        <label for="spesialisasi">Spesialisasi</label>
        <input type="text" id="spesialisasi" name="spesialisasi" placeholder="Contoh: Zumba" value="{{ old('spesialisasi', $instruktur->spesialisasi ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="jadwal">Jadwal</label>
        <input type="text" id="jadwal" name="jadwal" placeholder="Contoh: 13:00 - 14:00" value="{{ old('jadwal', $instruktur->jadwal ?? '') }}">
    </div>

    <div class="form-field">
        <label for="status">Status</label>
        @php
            $selectedStatus = old('status', $instruktur->status ?? 'Aktif');
        @endphp
        <select id="status" name="status">
            <option value="Aktif" {{ $selectedStatus === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ $selectedStatus === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
</div>

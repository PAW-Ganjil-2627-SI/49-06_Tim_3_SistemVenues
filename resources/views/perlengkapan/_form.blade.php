<div class="form-grid">
    <div class="form-field">
        <label for="nama">Nama Perlengkapan</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Raket Badminton" value="{{ old('nama', $perlengkapan->nama ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="merek">Merek</label>
        <input type="text" id="merek" name="merek" placeholder="Contoh: Yonex" value="{{ old('merek', $perlengkapan->merek ?? '') }}">
    </div>

    <div class="form-field">
        <label for="kategori">Kategori</label>
        @php
            $selectedKategori = old('kategori', $perlengkapan->kategori ?? 'Bulutangkis');
        @endphp
        <select id="kategori" name="kategori">
            <option value="Bulutangkis" {{ $selectedKategori === 'Bulutangkis' ? 'selected' : '' }}>Bulutangkis</option>
            <option value="Basket" {{ $selectedKategori === 'Basket' ? 'selected' : '' }}>Basket</option>
            <option value="Futsal" {{ $selectedKategori === 'Futsal' ? 'selected' : '' }}>Futsal</option>
            <option value="Sepak Bola" {{ $selectedKategori === 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
            <option value="Padel" {{ $selectedKategori === 'Padel' ? 'selected' : '' }}>Padel</option>
            <option value="Tenis" {{ $selectedKategori === 'Tenis' ? 'selected' : '' }}>Tenis</option>
        </select>
    </div>

    <div class="form-field">
        <label for="kondisi">Kondisi</label>
        @php
            $selectedKondisi = old('kondisi', $perlengkapan->kondisi ?? 'Baik');
        @endphp
        <select id="kondisi" name="kondisi">
            <option value="Baik" {{ $selectedKondisi === 'Baik' ? 'selected' : '' }}>Baik</option>
            <option value="Perlu Perawatan" {{ $selectedKondisi === 'Perlu Perawatan' ? 'selected' : '' }}>Perlu Perawatan</option>
        </select>
    </div>

    <div class="form-field">
        <label for="lapangan_id">Lapangan Peruntukan</label>
        @php
            $selectedLapangan = old('lapangan_id', $perlengkapan->lapangan_id ?? '');
        @endphp
        <select id="lapangan_id" name="lapangan_id">
            <option value="">-- Alat umum (semua lapangan) --</option>
            @foreach($lapangans as $lapangan)
                <option value="{{ $lapangan->id }}" {{ (string) $selectedLapangan === (string) $lapangan->id ? 'selected' : '' }}>
                    {{ $lapangan->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="tarif">Tarif per Hari (Rp)</label>
        <input type="number" id="tarif" name="tarif" min="0" placeholder="25000" value="{{ old('tarif', $perlengkapan->tarif ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="stok_tersedia">Stok Tersedia (Unit)</label>
        <input type="number" id="stok_tersedia" name="stok_tersedia" min="0" placeholder="12" value="{{ old('stok_tersedia', $perlengkapan->stok_tersedia ?? 1) }}" required>
    </div>

    <div class="form-field">
        <label for="stok_disewa">Stok Sedang Disewa (Unit)</label>
        <input type="number" id="stok_disewa" name="stok_disewa" min="0" placeholder="0" value="{{ old('stok_disewa', $perlengkapan->stok_disewa ?? 0) }}" required>
    </div>
</div>

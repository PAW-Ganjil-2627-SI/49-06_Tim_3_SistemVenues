<div class="form-grid">
    <div class="form-field">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Ahmad Fauzi" value="{{ old('nama', $member->nama ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Contoh: ahmad@example.com" value="{{ old('email', $member->email ?? '') }}">
    </div>

    <div class="form-field">
        <label for="telepon">Telepon</label>
        <input type="text" id="telepon" name="telepon" placeholder="Contoh: 081234567890" value="{{ old('telepon', $member->telepon ?? '') }}">
    </div>

    <div class="form-field">
        <label for="tingkat">Tingkat Keanggotaan</label>
        @php
            $selectedTingkat = old('tingkat', $member->tingkat ?? 'Basic');
        @endphp
        <select id="tingkat" name="tingkat">
            <option value="Basic" {{ $selectedTingkat === 'Basic' ? 'selected' : '' }}>Basic</option>
            <option value="Gold" {{ $selectedTingkat === 'Gold' ? 'selected' : '' }}>Gold</option>
            <option value="VIP" {{ $selectedTingkat === 'VIP' ? 'selected' : '' }}>VIP</option>
        </select>
    </div>

    <div class="form-field">
        <label for="aktif_sejak">Aktif Sejak (Tahun)</label>
        <input type="number" id="aktif_sejak" name="aktif_sejak" min="2000" max="2100" value="{{ old('aktif_sejak', $member->aktif_sejak ?? date('Y')) }}" required>
    </div>

    <div class="form-field">
        <label for="status">Status</label>
        @php
            $selectedStatus = old('status', $member->status ?? 'Aktif');
        @endphp
        <select id="status" name="status">
            <option value="Aktif" {{ $selectedStatus === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ $selectedStatus === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
</div>

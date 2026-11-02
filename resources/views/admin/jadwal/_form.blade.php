@csrf
<div class="mb-3">
    <label for="dokter_id" class="form-label">Dokter</label>
    <select class="form-select @error('dokter_id') is-invalid @enderror" id="dokter_id" name="dokter_id">
        <option value="">-- Pilih Dokter --</option>
        @foreach ($dokterList as $d)
            <option value="{{ $d->id }}"
                {{ old('dokter_id', $jadwal->dokter_id ?? '') == $d->id ? 'selected' : '' }}>
                {{ $d->nama }} ({{ $d->spesialisasi }})
            </option>
        @endforeach
    </select>
    @error('dokter_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="hari" class="form-label">Hari</label>
    <select class="form-select @error('hari') is-invalid @enderror" id="hari" name="hari">
        <option value="">-- Pilih Hari --</option>
        @foreach ($hariList as $h)
            <option value="{{ $h }}" {{ old('hari', $jadwal->hari ?? '') == $h ? 'selected' : '' }}>
                {{ $h }}
            </option>
        @endforeach
    </select>
    @error('hari')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jam_mulai" class="form-label">Jam Mulai</label>
    <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" id="jam_mulai" name="jam_mulai"
        value="{{ old('jam_mulai', isset($jadwal->jam_mulai) ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
    @error('jam_mulai')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jam_selesai" class="form-label">Jam Selesai</label>
    <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" id="jam_selesai" name="jam_selesai"
        value="{{ old('jam_selesai', isset($jadwal->jam_selesai) ? substr($jadwal->jam_selesai, 0, 5) : '') }}">
    @error('jam_selesai')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>

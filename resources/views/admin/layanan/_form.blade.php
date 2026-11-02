@csrf
                <div class="mb-3">
                    <label for="kategori_layanan_id" class="form-label">Kategori</label>
                    <select class="form-select @error('kategori_layanan_id') is-invalid @enderror"
                        id="kategori_layanan_id" name="kategori_layanan_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k->id }}"
                                {{ old('kategori_layanan_id', $layanan->kategori_layanan_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_layanan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text" class="form-control @error('nama_layanan') is-invalid @enderror" id="nama_layanan" name="nama_layanan"
                        value="{{ old('nama_layanan', $layanan->nama_layanan) }}">
                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tarif" class="form-label">Tarif (Rp)</label>
                    <input type="number" class="form-control @error('tarif') is-invalid @enderror" id="tarif" name="tarif"
                        value="{{ old('tarif', $layanan->tarif) }}" min="0">
                    @error('tarif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="durasi_menit" class="form-label">Durasi (menit)</label>
                    <input type="number" class="form-control @error('durasi_menit') is-invalid @enderror" id="durasi_menit" name="durasi_menit"
                        value="{{ old('durasi_menit', $layanan->durasi_menit) }}" min="5">
                    @error('durasi_menit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>

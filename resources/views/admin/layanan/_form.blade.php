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

                {{-- ===== GAMBAR LAYANAN (UPLOAD MULTIPLE) ===== --}}
                <div class="mb-3">
                    <label class="form-label">Gambar Layanan</label>

                    {{-- Gambar yang sudah tersimpan (hanya muncul di halaman edit) --}}
                    @if ($layanan->exists && $layanan->images->isNotEmpty())
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            @foreach ($layanan->images as $gambar)
                                <div class="text-center" style="width: 100px;">
                                    <img src="{{ asset('storage/' . $gambar->filename) }}" alt="Gambar layanan"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                    {{-- Tombol memakai atribut form=... karena tag <form> tidak boleh bersarang --}}
                                    <button type="submit" form="hapus-gambar-{{ $gambar->id }}"
                                        class="btn btn-sm btn-outline-danger w-100 mt-1"
                                        onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Input multiple: name="filename[]" + atribut multiple (sesuai referensi dosen) --}}
                    <input type="file" class="form-control @error('filename') is-invalid @enderror" id="filename"
                        name="filename[]" accept="image/*" multiple>
                    <small class="text-muted d-block mt-1">
                        Boleh pilih lebih dari satu gambar (tahan Ctrl). JPG, PNG, atau WEBP, maksimal 2 MB per gambar.
                    </small>

                    @error('filename')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    @foreach ($errors->get('filename.*') as $pesanList)
                        @foreach ($pesanList as $pesan)
                            <div class="text-danger small">{{ $pesan }}</div>
                        @endforeach
                    @endforeach

                    {{-- Preview gambar yang baru dipilih --}}
                    <div id="preview-gambar" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>

                <script>
                    document.getElementById('filename').addEventListener('change', function (e) {
                        const box = document.getElementById('preview-gambar');
                        box.innerHTML = '';
                        Array.from(e.target.files).forEach(function (file) {
                            const img = document.createElement('img');
                            img.src = URL.createObjectURL(file);
                            img.style.cssText = 'width:80px;height:80px;object-fit:cover;border-radius:8px;';
                            box.appendChild(img);
                        });
                    });
                </script>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>

@if ($errors->any())
    <div class="pesan error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Nama Supplier</label>
<input type="text" name="nama_supplier" placeholder="Contoh: CV Sumber Pangan"
       value="{{ old('nama_supplier', $supplier?->nama_supplier) }}">

<label>Kategori Bahan</label>
<select name="kategori_bahan">
    <option value="">-- Pilih Kategori --</option>
    <option value="Segar" @selected(old('kategori_bahan', $supplier?->kategori_bahan) === 'Segar')>Segar</option>
    <option value="Kering" @selected(old('kategori_bahan', $supplier?->kategori_bahan) === 'Kering')>Kering</option>
</select>

<label>Jenis Pasokan</label>
<input type="text" name="jenis_pasokan" placeholder="Contoh: Sayuran, Daging, Beras, Bumbu"
       value="{{ old('jenis_pasokan', $supplier?->jenis_pasokan) }}">

<label>Alamat Toko</label>
<textarea name="alamat_toko" rows="3"
          placeholder="Masukkan alamat lengkap toko/gudang">{{ old('alamat_toko', $supplier?->alamat_toko) }}</textarea>

<label>Foto Toko (Opsional)</label>
<input type="file" name="foto_toko" accept="image/*">
@if ($supplier?->foto_toko)
    <p style="margin-top:8px;">
        Foto saat ini:<br>
        <img src="{{ asset('storage/' . $supplier->foto_toko) }}"
             alt="{{ $supplier->nama_supplier }}"
             style="width:90px;height:90px;object-fit:cover;border-radius:4px;margin-top:4px;">
    </p>
@endif

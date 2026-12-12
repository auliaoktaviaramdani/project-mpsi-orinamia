@extends('layouts.simorin')
@section('title', 'Edit Pembelian - ' . $pembelian->no_beli)

@section('content')
<div style="max-width:760px;margin:0 auto;" x-data="{ preview: '', hapus: false,
  pilih(e) {
    const f = e.target.files[0];
    if (!f) { this.preview = ''; return; }
    if (f.size > 2 * 1024 * 1024) { alert('Ukuran gambar melebihi 2 MB.'); e.target.value = ''; this.preview = ''; return; }
    this.preview = URL.createObjectURL(f); this.hapus = false;
  } }">

  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
    <a href="{{ route('pembelian.show', $pembelian) }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali
    </a>
    <div>
      <h1 class="font-editorial" style="font-size:1.625rem;font-weight:600;">Edit Pembelian</h1>
      <p style="font-size:0.8125rem;color:var(--muted);">
        No. Beli: <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $pembelian->no_beli }}</span>
        &bull; Rincian bahan dan harga beli tetap mengikuti catatan transaksi awal.
      </p>
    </div>
  </div>

  <form action="{{ route('pembelian.update', $pembelian) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="panel" style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:16px;">
      <div>
        <label for="supplier_id" class="form-label">Supplier <span style="color:var(--danger);">*</span></label>
        <select name="supplier_id" id="supplier_id" class="form-input" required>
          @foreach($suppliers as $s)
          <option value="{{ $s->id }}" {{ old('supplier_id', $pembelian->supplier_id) == $s->id ? 'selected' : '' }}>
            {{ $s->no_supplier }} - {{ $s->nama }}
          </option>
          @endforeach
        </select>
        @error('supplier_id')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="tgl_beli" class="form-label">Tanggal Beli <span style="color:var(--danger);">*</span></label>
        <input type="date" name="tgl_beli" id="tgl_beli" class="form-input font-num"
               value="{{ old('tgl_beli', $pembelian->tgl_beli->toDateString()) }}" required>
        @error('tgl_beli')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="no_faktur" class="form-label">No. Faktur Supplier</label>
        <input type="text" name="no_faktur" id="no_faktur" class="form-input font-num"
               value="{{ old('no_faktur', $pembelian->no_faktur) }}" placeholder="FK-XXXX (opsional)">
        @error('no_faktur')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="grid-column:1 / -1;">
        <label for="foto_faktur" class="form-label">Bukti Faktur (gambar)</label>

        @if($pembelian->foto_faktur)
        <div x-show="!hapus && !preview" style="margin-bottom:10px;">
          <img src="{{ $pembelian->foto_faktur_url }}" alt="Bukti faktur saat ini"
               style="max-height:200px;max-width:100%;border:1px solid var(--border);border-radius:8px;">
          <label style="display:flex;align-items:center;gap:6px;margin-top:8px;font-size:0.8rem;color:var(--danger);cursor:pointer;">
            <input type="checkbox" name="hapus_foto" value="1" x-model="hapus"> Hapus bukti faktur ini
          </label>
        </div>
        @endif

        <input type="file" name="foto_faktur" id="foto_faktur" class="form-input"
               accept="image/png,image/jpeg,image/webp" @change="pilih($event)" style="padding:8px;">
        <p style="font-size:0.72rem;color:var(--muted);margin-top:4px;">
          {{ $pembelian->foto_faktur ? 'Pilih file baru untuk mengganti.' : 'Opsional.' }} JPG / PNG / WEBP, maksimal 2 MB.
        </p>
        <img x-show="preview" :src="preview" alt="Pratinjau bukti faktur baru"
             style="display:none;margin-top:10px;max-height:220px;max-width:100%;border:1px solid var(--border);border-radius:8px;">
        @error('foto_faktur')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
      <a href="{{ route('pembelian.show', $pembelian) }}" class="btn-outline">Batal</a>
      <button type="submit" class="btn-primary" id="btn-update-pembelian">
        <i class="ph ph-check" aria-hidden="true"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>
</div>
@endsection

@extends('layouts.simorin')
@section('title', 'Pesanan Baru')

@section('content')
<!-- DEF-05: x-data placed on outer wrapper so both form and modal share Alpine scope -->
<div style="max-width:940px;margin:0 auto;" x-data="pesananForm()">

  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
    <a href="{{ route('penjualan.index') }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali
    </a>
    <div>
      <h1 class="font-editorial" style="font-size:1.625rem;font-weight:600;">Catat Pesanan Baru</h1>
      <p style="font-size:0.8125rem;color:var(--muted);">
        No. Pesanan: <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $noJual }}</span>
        &bull; Pencatat: <strong style="color:var(--text);">{{ auth()->user()->name }}</strong>
      </p>
    </div>
  </div>

  <form action="{{ route('penjualan.store') }}" method="POST" id="form-pesanan" @submit="isSubmitting = true">
    @csrf

    <div style="display:grid;gap:20px;">

      <!-- Info Pesanan -->
      <div class="panel" style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">
        <div>
          <label for="pelanggan_id" class="form-label">Pelanggan <span style="color:var(--danger);">*</span></label>
          <div style="display:flex;gap:8px;">
            <select name="pelanggan_id" id="pelanggan_id" class="form-input" required style="flex:1;">
              <option value="">-- Pilih Pelanggan --</option>
              @foreach($pelanggans as $pl)
              <option value="{{ $pl->id }}" {{ old('pelanggan_id') == $pl->id ? 'selected' : '' }}>
                {{ $pl->no_pelanggan }} - {{ $pl->nama }}
              </option>
              @endforeach
            </select>
            @can('admin')
            <button type="button" class="btn-outline" style="min-height:44px;padding:6px 12px;white-space:nowrap;font-size:0.78rem;"
                    @click="openNewPelanggan()" id="btn-pelanggan-baru">
              <i class="ph ph-plus" aria-hidden="true"></i>
              Baru
            </button>
            @endcan
          </div>
          @error('pelanggan_id')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="tgl_jual" class="form-label">Tanggal Pesanan <span style="color:var(--danger);">*</span></label>
          <input type="date" name="tgl_jual" id="tgl_jual" class="form-input font-num"
                 value="{{ old('tgl_jual', $today) }}" required>
          @error('tgl_jual')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
      </div>

      <!-- Item Pakaian -->
      <div class="panel">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
          <div style="display:flex;align-items:center;gap:8px;">
            <i class="ph-duotone ph-t-shirt" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
            <h2 style="font-weight:700;font-size:0.9375rem;">Item Pakaian Dipesan</h2>
            <span class="font-num" style="font-size:0.72rem;padding:2px 8px;border-radius:6px;background:var(--tint);color:var(--muted);" x-text="items.length + ' baris'"></span>
          </div>
          <button type="button" class="btn-outline" style="min-height:38px;padding:4px 12px;font-size:0.78rem;"
                  @click="addItem()" id="btn-tambah-item">
            <i class="ph ph-plus" aria-hidden="true"></i>
            Tambah Item
          </button>
        </div>

        <div style="overflow-x:auto;">
          <table class="tbl" style="min-width:660px;">
            <thead>
              <tr>
                <th>Nama Item Pakaian</th>
                <th style="width:110px;">Ukuran</th>
                <th style="width:90px;">Qty</th>
                <th style="width:170px;">Harga Satuan (Rp)</th>
                <th style="text-align:right;width:150px;">Subtotal</th>
                <th style="width:52px;"></th>
              </tr>
            </thead>
            <tbody>
              <template x-for="(item, idx) in items" :key="idx">
                <tr>
                  <td>
                    <input type="text" :name="`items[${idx}][nama_item]`" x-model="item.nama_item"
                           class="form-input" style="min-height:40px;" required placeholder="cth. Scrub OKA Toska">
                  </td>
                  <td>
                    <input type="text" :name="`items[${idx}][ukuran]`" x-model="item.ukuran"
                           class="form-input" style="min-height:40px;" placeholder="S/M/L/XL">
                  </td>
                  <td>
                    <input type="number" :name="`items[${idx}][qty]`" x-model.number="item.qty"
                           @input="calcItem(idx)" class="form-input font-num" style="min-height:40px;"
                           min="1" step="1" required>
                  </td>
                  <td>
                    <input type="number" :name="`items[${idx}][harga_satuan]`" x-model.number="item.harga_satuan"
                           @input="calcItem(idx)" class="form-input font-num" style="min-height:40px;"
                           min="0" step="1" required>
                  </td>
                  <td style="text-align:right;">
                    <span class="font-num" style="font-weight:700;font-size:0.875rem;" x-text="'Rp ' + formatNum(item.subtotal)"></span>
                  </td>
                  <td style="text-align:center;">
                    <button type="button" @click="removeItem(idx)"
                            style="background:none;border:none;cursor:pointer;color:var(--danger);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;"
                            x-show="items.length > 1" title="Hapus baris" aria-label="Hapus baris item">
                      <i class="ph ph-trash" style="font-size:1.05rem;" aria-hidden="true"></i>
                    </button>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>

        <div style="padding:16px 20px;background:var(--tint);border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
          <span style="font-size:0.8375rem;color:var(--muted);">Total Nilai Pesanan:</span>
          <span class="font-num" style="font-size:1.3rem;font-weight:700;color:var(--accent);" x-text="'Rp ' + formatNum(grandTotal)"></span>
        </div>
      </div>

      <!-- Konfigurasi Invoice -->
      <div class="panel">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
          <div style="display:flex;align-items:center;gap:8px;">
            <i class="ph-duotone ph-invoice" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
            <h2 style="font-weight:700;font-size:0.9375rem;">Konfigurasi Invoice Dua Termin (Terbit Otomatis)</h2>
          </div>
          <p style="font-size:0.8rem;color:var(--muted);margin-top:4px;">Atur persentase DP dan jatuh tempo. Sistem menerbitkan Invoice DP dan Invoice Pelunasan secara otomatis.</p>
        </div>

        <div style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">

          <!-- Invoice DP -->
          <div style="padding:16px;border:1px solid var(--border);border-radius:10px;background:var(--bg);">
            <div style="font-size:0.75rem;font-weight:700;color:var(--accent);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.05em;">
              Invoice DP (Uang Muka)
            </div>
            <div style="margin-bottom:12px;">
              <label class="form-label" for="dp_persen">Persentase DP (1 hingga 100%)</label>
              <div style="display:flex;align-items:center;gap:8px;">
                <input type="number" name="dp_persen" id="dp_persen" class="form-input font-num"
                       x-model.number="dpPersen"
                       min="1" max="100" step="1" value="{{ old('dp_persen', 50) }}" required>
                <span style="font-weight:700;color:var(--muted);">%</span>
              </div>
              <div style="display:flex;gap:6px;margin-top:8px;flex-wrap:wrap;">
                <button type="button" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;"
                        :style="dpPersen === 30 ? 'border-color:var(--accent);color:var(--accent);background:var(--accent-soft);' : ''"
                        @click="dpPersen = 30">30%</button>
                <button type="button" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;"
                        :style="dpPersen === 50 ? 'border-color:var(--accent);color:var(--accent);background:var(--accent-soft);' : ''"
                        @click="dpPersen = 50">50% (SOP MOU)</button>
                <button type="button" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;"
                        :style="dpPersen === 100 ? 'border-color:var(--accent);color:var(--accent);background:var(--accent-soft);' : ''"
                        @click="dpPersen = 100">100%</button>
              </div>
            </div>
            <div style="margin-bottom:12px;">
              <label class="form-label" for="dp_jatuh_tempo">Jatuh Tempo DP</label>
              <input type="date" name="dp_jatuh_tempo" id="dp_jatuh_tempo" class="form-input font-num"
                     value="{{ old('dp_jatuh_tempo', now()->addDays(14)->toDateString()) }}" required>
            </div>
            <div style="font-size:0.8125rem;color:var(--muted);padding-top:8px;border-top:1px dashed var(--border);display:flex;justify-content:space-between;">
              <span>Nominal DP:</span>
              <span class="font-num" style="font-weight:700;color:var(--text);" x-text="'Rp ' + formatNum(dpJumlah)"></span>
            </div>
          </div>

          <!-- Invoice Pelunasan -->
          <div style="padding:16px;border:1px solid var(--border);border-radius:10px;background:var(--bg);">
            <div style="font-size:0.75rem;font-weight:700;color:var(--muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.05em;">
              Invoice Pelunasan (Sisa)
            </div>
            <div style="margin-bottom:12px;">
              <div class="form-label">Sisa Pelunasan</div>
              <div class="font-num" style="font-size:1.25rem;font-weight:700;min-height:44px;display:flex;align-items:center;color:var(--text);">
                <span x-text="'Rp ' + formatNum(lnJumlah)"></span>
              </div>
            </div>
            <div style="margin-bottom:12px;">
              <label class="form-label" for="ln_jatuh_tempo">Estimasi Jatuh Tempo Pelunasan</label>
              <input type="date" name="ln_jatuh_tempo" id="ln_jatuh_tempo" class="form-input font-num"
                     value="{{ old('ln_jatuh_tempo', now()->addWeekdays(14)->toDateString()) }}" required>
            </div>
            <div style="font-size:0.8rem;color:var(--muted);padding-top:8px;border-top:1px dashed var(--border);line-height:1.45;">
              Otomatis diperbarui menjadi 14 hari kerja setelah barang ditandai Terkirim (dapat disesuaikan per klien).
            </div>
          </div>
        </div>
      </div>

      <!-- Submit -->
      <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('penjualan.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-primary" id="btn-simpan-pesanan" :disabled="isSubmitting">
          <i :class="isSubmitting ? 'ph ph-spinner-gap spin' : 'ph ph-check'" style="font-size:1.05rem;" aria-hidden="true"></i>
          <span x-text="isSubmitting ? 'Menyimpan Pesanan...' : 'Simpan Pesanan & Terbitkan Invoice'"></span>
        </button>
      </div>

    </div>
  </form>

  <!-- Modal: Pelanggan Baru (Inside pesananForm() Alpine scope!) -->
  @can('admin')
  <div x-show="showNewPelanggan" x-cloak
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       class="modal-overlay"
       @click.self="showNewPelanggan = false"
       @keydown.escape.window="showNewPelanggan = false"
       role="dialog" aria-modal="true" aria-label="Form Pelanggan Baru" id="modal-pelanggan-baru">
    <div class="modal-box" @click.stop>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <div style="display:flex;align-items:center;gap:8px;">
          <i class="ph-duotone ph-buildings" style="font-size:1.25rem;color:var(--accent);" aria-hidden="true"></i>
          <h2 style="font-weight:700;font-size:1.1rem;color:var(--text);">Tambah Pelanggan Baru</h2>
        </div>
        <button type="button" @click="showNewPelanggan = false" aria-label="Tutup modal"
                style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
          <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
        </button>
      </div>

      <template x-if="pelangganError">
        <div role="alert" style="padding:10px 12px;background:var(--danger-bg);border:1px solid var(--danger-border);border-radius:8px;color:var(--danger);font-size:0.8rem;margin-bottom:14px;"
             x-text="pelangganError"></div>
      </template>

      <form id="form-quick-pelanggan" @submit.prevent="submitQuickPelanggan()">
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qp-nama">Nama Instansi / Pelanggan <span style="color:var(--danger);">*</span></label>
          <input type="text" id="qp-nama" class="form-input" required placeholder="cth. RS Sari Asih / PT Maju Bersama">
        </div>
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qp-tlp">No. Telepon</label>
          <input type="text" id="qp-tlp" class="form-input font-num" placeholder="021-xxxxxxx atau 0812xxxx">
        </div>
        <div style="margin-bottom:20px;">
          <label class="form-label" for="qp-alamat">Alamat</label>
          <textarea id="qp-alamat" class="form-input" rows="2" placeholder="Kota atau alamat lengkap"></textarea>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;">
          <button type="button" class="btn-outline" @click="showNewPelanggan = false" :disabled="isSavingPelanggan">Batal</button>
          <button type="submit" class="btn-primary" id="btn-simpan-pelanggan-baru" :disabled="isSavingPelanggan">
            <i :class="isSavingPelanggan ? 'ph ph-spinner-gap spin' : 'ph ph-floppy-disk'" aria-hidden="true"></i>
            <span x-text="isSavingPelanggan ? 'Menyimpan...' : 'Simpan Pelanggan'"></span>
          </button>
        </div>
      </form>
    </div>
  </div>
  @endcan

</div>
@endsection

@push('scripts')
<script>
@php
  $oldPenjualanItems = old('items');
@endphp
const initialPenjualanItems = @json($oldPenjualanItems);

function pesananForm() {
  let defaultItems = [{ nama_item: '', ukuran: '', qty: 1, harga_satuan: 0, subtotal: 0 }];
  if (Array.isArray(initialPenjualanItems) && initialPenjualanItems.length > 0) {
    defaultItems = initialPenjualanItems.map(i => {
      const q = parseInt(i.qty, 10) || 1;
      const h = parseFloat(i.harga_satuan) || 0;
      return {
        nama_item: i.nama_item || '',
        ukuran: i.ukuran || '',
        qty: q,
        harga_satuan: h,
        subtotal: q * h,
      };
    });
  }

  return {
    isSubmitting: false,
    showNewPelanggan: false,
    isSavingPelanggan: false,
    pelangganError: '',
    dpPersen: {{ (int) old('dp_persen', 50) }},
    items: defaultItems,

    get grandTotal() {
      return this.items.reduce((s, i) => s + (i.subtotal || 0), 0);
    },
    get dpJumlah() {
      return Math.round(this.grandTotal * (this.dpPersen / 100));
    },
    get lnJumlah() {
      return Math.max(0, this.grandTotal - this.dpJumlah);
    },

    openNewPelanggan() {
      this.pelangganError = '';
      this.showNewPelanggan = true;
      this.$nextTick(() => document.getElementById('qp-nama')?.focus());
    },
    calcItem(idx) {
      const item = this.items[idx];
      item.subtotal = (parseFloat(item.qty) || 0) * (parseFloat(item.harga_satuan) || 0);
    },
    addItem() {
      this.items.push({ nama_item: '', ukuran: '', qty: 1, harga_satuan: 0, subtotal: 0 });
    },
    removeItem(idx) {
      if (this.items.length > 1) this.items.splice(idx, 1);
    },
    formatNum(n) {
      return Math.round(n || 0).toLocaleString('id-ID');
    },

    async submitQuickPelanggan() {
      this.pelangganError = '';
      const namaEl = document.getElementById('qp-nama');
      const tlpEl = document.getElementById('qp-tlp');
      const alamatEl = document.getElementById('qp-alamat');

      const nama = (namaEl?.value || '').trim();
      if (!nama) {
        this.pelangganError = 'Nama instansi atau pelanggan wajib diisi.';
        return;
      }

      this.isSavingPelanggan = true;
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('{{ route('master.pelanggan.quick') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({
            nama: nama,
            tlp: tlpEl?.value || '',
            alamat: alamatEl?.value || '',
          }),
        });

        const json = await res.json();
        if (res.ok && json.success) {
          const sel = document.getElementById('pelanggan_id');
          const opt = document.createElement('option');
          opt.value = json.pelanggan.id;
          opt.text = json.pelanggan.no_pelanggan + ' - ' + json.pelanggan.nama;
          opt.selected = true;
          sel.appendChild(opt);
          sel.value = String(json.pelanggan.id);

          if (namaEl) namaEl.value = '';
          if (tlpEl) tlpEl.value = '';
          if (alamatEl) alamatEl.value = '';
          this.showNewPelanggan = false;
        } else {
          this.pelangganError = json.message || (json.errors ? Object.values(json.errors).flat().join(', ') : 'Gagal menyimpan pelanggan.');
        }
      } catch (err) {
        this.pelangganError = 'Terjadi gangguan koneksi ke server. Silakan coba lagi.';
      } finally {
        this.isSavingPelanggan = false;
      }
    },
  };
}
</script>
@endpush

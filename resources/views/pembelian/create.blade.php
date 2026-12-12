@extends('layouts.simorin')
@section('title', 'Catat Pembelian Bahan')

@section('content')
<div style="max-width:940px;margin:0 auto;" x-data="pembelianForm()">

  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
    <a href="{{ route('pembelian.index') }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali
    </a>
    <div>
      <h1 class="font-editorial" style="font-size:1.625rem;font-weight:600;">Catat Pembelian Bahan Baku</h1>
      <p style="font-size:0.8125rem;color:var(--muted);">
        No. Beli: <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $noBeli }}</span>
        &bull; Pencatat: <strong style="color:var(--text);">{{ auth()->user()->name }}</strong>
      </p>
    </div>
  </div>

  <form action="{{ route('pembelian.store') }}" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true">
    @csrf

    <div style="display:grid;gap:20px;">

      <!-- Info Pembelian -->
      <div class="panel" style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:16px;">
        <div>
          <label for="supplier_id" class="form-label">Supplier <span style="color:var(--danger);">*</span></label>
          <div style="display:flex;gap:8px;">
            <select name="supplier_id" id="supplier_id" class="form-input" required style="flex:1;">
              <option value="">-- Pilih Supplier --</option>
              @foreach($suppliers as $s)
              <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                {{ $s->no_supplier }} - {{ $s->nama }}
              </option>
              @endforeach
            </select>
            <button type="button" class="btn-outline" style="min-height:44px;padding:6px 12px;white-space:nowrap;font-size:0.78rem;"
                    @click="openNewSupplier()" id="btn-supplier-baru">
              <i class="ph ph-plus" aria-hidden="true"></i>
              Baru
            </button>
          </div>
          @error('supplier_id')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="tgl_beli" class="form-label">Tanggal Beli <span style="color:var(--danger);">*</span></label>
          <input type="date" name="tgl_beli" id="tgl_beli" class="form-input font-num"
                 value="{{ old('tgl_beli', $today) }}" required>
          @error('tgl_beli')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="no_faktur" class="form-label">No. Faktur Supplier</label>
          <input type="text" name="no_faktur" id="no_faktur" class="form-input font-num"
                 value="{{ old('no_faktur') }}" placeholder="FK-XXXX (opsional)">
        </div>

        <!-- Revisi #9: upload bukti faktur -->
        <div style="grid-column:1 / -1;">
          <label for="foto_faktur" class="form-label">Bukti Faktur (gambar)</label>
          <input type="file" name="foto_faktur" id="foto_faktur" class="form-input"
                 accept="image/png,image/jpeg,image/webp"
                 @change="previewFaktur($event)" style="padding:8px;">
          <p style="font-size:0.72rem;color:var(--muted);margin-top:4px;">Opsional. Format JPG / PNG / WEBP, maksimal 2 MB.</p>
          <img x-show="fakturPreview" :src="fakturPreview" alt="Pratinjau bukti faktur"
               style="display:none;margin-top:10px;max-height:220px;max-width:100%;border:1px solid var(--border);border-radius:8px;">
          @error('foto_faktur')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
      </div>

      <!-- Item Bahan Baku -->
      <div class="panel">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
          <div style="display:flex;align-items:center;gap:8px;">
            <i class="ph-duotone ph-swatches" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
            <h2 style="font-weight:700;font-size:0.9375rem;">Item Bahan Baku</h2>
            <span class="font-num" style="font-size:0.72rem;padding:2px 8px;border-radius:6px;background:var(--tint);color:var(--muted);" x-text="items.length + ' baris'"></span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <!-- DEF-06: Quick Add Bahan Baku directly from Pembelian form -->
            <button type="button" class="btn-outline" style="min-height:38px;padding:4px 12px;font-size:0.78rem;color:var(--accent);border-color:var(--accent);"
                    @click="openNewBahan()" id="btn-bahan-baru-modal">
              <i class="ph ph-plus-circle" aria-hidden="true"></i>
              Bahan Baru
            </button>
            <button type="button" class="btn-outline" style="min-height:38px;padding:4px 12px;font-size:0.78rem;"
                    @click="addItem()" id="btn-tambah-bahan">
              <i class="ph ph-plus" aria-hidden="true"></i>
              Tambah Baris
            </button>
          </div>
        </div>

        <div style="overflow-x:auto;">
          <table class="tbl" style="min-width:680px;">
            <thead>
              <tr>
                <th>Bahan Baku</th>
                <th style="width:100px;text-align:center;">Satuan</th>
                <th style="width:130px;">Qty</th>
                <th style="width:190px;">Harga Satuan (Rp)</th>
                <th style="text-align:right;width:160px;">Subtotal</th>
                <th style="width:52px;"></th>
              </tr>
            </thead>
            <tbody>
              <template x-for="(item, idx) in items" :key="idx">
                <tr>
                  <td>
                    <select :name="`items[${idx}][bahan_id]`" x-model="item.bahan_id"
                            @change="onBahanChange(idx)" class="form-input" required style="min-height:40px;">
                      <option value="">-- Pilih Bahan Baku --</option>
                      <template x-for="b in bahanOptions" :key="b.id">
                        <option :value="String(b.id)" :selected="String(item.bahan_id) === String(b.id)"
                                x-text="b.no_bahan + ' - ' + b.nama_bahan + ' (' + b.satuan + ')'"></option>
                      </template>
                    </select>
                  </td>
                  <td style="text-align:center;">
                    <span class="font-num" style="font-size:0.75rem;padding:3px 8px;border-radius:6px;background:var(--tint);color:var(--muted);text-transform:lowercase;"
                          x-text="getSatuan(item.bahan_id) || '-'"></span>
                  </td>
                  <td>
                    <input type="number" :name="`items[${idx}][qty]`" x-model.number="item.qty"
                           @input="calcItem(idx)" class="form-input font-num"
                           min="0.01" step="0.01" required style="min-height:40px;" placeholder="0">
                  </td>
                  <td>
                    <div>
                      <input type="number" :name="`items[${idx}][harga_satuan_saat_transaksi]`"
                             x-model.number="item.harga" @input="calcItem(idx)"
                             class="form-input font-num" min="0" step="1" required style="min-height:40px;" placeholder="0">
                      <div class="font-num" style="font-size:0.7rem;color:var(--muted);margin-top:2px;"
                           x-text="'Rp ' + formatNum(item.harga)"></div>
                    </div>
                  </td>
                  <td style="text-align:right;">
                    <span class="font-num" style="font-weight:700;color:var(--text);" x-text="'Rp ' + formatNum(item.subtotal)"></span>
                  </td>
                  <td style="text-align:center;">
                    <button type="button" @click="removeItem(idx)"
                            style="background:none;border:none;cursor:pointer;color:var(--danger);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;"
                            x-show="items.length > 1"
                            title="Hapus baris bahan"
                            aria-label="Hapus baris bahan">
                      <i class="ph ph-trash" style="font-size:1.05rem;" aria-hidden="true"></i>
                    </button>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>

        <div style="padding:16px 20px;background:var(--tint);border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
          <span style="font-size:0.8375rem;color:var(--muted);">Total Nilai Pembelian (Snapshot HPP):</span>
          <span class="font-num" style="font-size:1.35rem;font-weight:700;color:var(--accent);" x-text="'Rp ' + formatNum(grandTotal)"></span>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('pembelian.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-primary" id="btn-simpan-pembelian" :disabled="isSubmitting || grandTotal <= 0">
          <i :class="isSubmitting ? 'ph ph-spinner-gap spin' : 'ph ph-check'" style="font-size:1.05rem;" aria-hidden="true"></i>
          <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Pembelian'"></span>
        </button>
      </div>
    </div>
  </form>

  <!-- Modal Supplier Baru -->
  <div x-show="showNewSupplier" x-cloak x-transition class="modal-overlay"
       @click.self="showNewSupplier = false"
       @keydown.escape.window="showNewSupplier = false"
       role="dialog" aria-modal="true" aria-label="Form Supplier Baru" id="modal-supplier-baru">
    <div class="modal-box" @click.stop style="max-width:440px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <div style="display:flex;align-items:center;gap:8px;">
          <i class="ph-duotone ph-truck" style="font-size:1.25rem;color:var(--accent);" aria-hidden="true"></i>
          <h2 style="font-weight:700;font-size:1.1rem;">Tambah Supplier Baru</h2>
        </div>
        <button type="button" @click="showNewSupplier = false" aria-label="Tutup modal"
                style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
          <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
        </button>
      </div>

      <template x-if="supplierError">
        <div role="alert" style="padding:10px 12px;background:var(--danger-bg);border:1px solid var(--danger-border);border-radius:8px;color:var(--danger);font-size:0.8rem;margin-bottom:14px;"
             x-text="supplierError"></div>
      </template>

      <form @submit.prevent="submitQuickSupplier()">
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qs-nama">Nama Supplier <span style="color:var(--danger);">*</span></label>
          <input type="text" id="qs-nama" class="form-input" required placeholder="Nama toko / supplier">
        </div>
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qs-alamat">Alamat</label>
          <input type="text" id="qs-alamat" class="form-input" placeholder="Pasar Tanah Abang, Jakarta Pusat">
        </div>
        <div style="margin-bottom:20px;">
          <label class="form-label" for="qs-tlp">No. Telepon</label>
          <input type="text" id="qs-tlp" class="form-input font-num" placeholder="021-xxxxxxx atau 0812xxxx">
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;">
          <button type="button" class="btn-outline" @click="showNewSupplier = false" :disabled="isSavingSupplier">Batal</button>
          <button type="submit" class="btn-primary" id="btn-simpan-supplier-baru" :disabled="isSavingSupplier">
            <i :class="isSavingSupplier ? 'ph ph-spinner-gap spin' : 'ph ph-floppy-disk'" aria-hidden="true"></i>
            <span x-text="isSavingSupplier ? 'Menyimpan...' : 'Simpan Supplier'"></span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- DEF-06: Modal Tambah Bahan Baku Baru (AJAX Quick Store, tanpa stok mati MTO) -->
  <div x-show="showNewBahan" x-cloak x-transition class="modal-overlay"
       @click.self="showNewBahan = false"
       @keydown.escape.window="showNewBahan = false"
       role="dialog" aria-modal="true" aria-label="Form Bahan Baku Baru" id="modal-bahan-baru">
    <div class="modal-box" @click.stop style="max-width:440px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <div style="display:flex;align-items:center;gap:8px;">
          <i class="ph-duotone ph-swatches" style="font-size:1.25rem;color:var(--accent);" aria-hidden="true"></i>
          <h2 style="font-weight:700;font-size:1.1rem;">Tambah Bahan Baku Baru</h2>
        </div>
        <button type="button" @click="showNewBahan = false" aria-label="Tutup modal"
                style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
          <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
        </button>
      </div>

      <p style="font-size:0.78rem;color:var(--muted);margin-bottom:14px;">
        Kode bahan (<span class="font-num">BB-NNN</span>) diterbitkan otomatis tanpa kolom stok mati sesuai model Make-to-Order.
      </p>

      <template x-if="bahanError">
        <div role="alert" style="padding:10px 12px;background:var(--danger-bg);border:1px solid var(--danger-border);border-radius:8px;color:var(--danger);font-size:0.8rem;margin-bottom:14px;"
             x-text="bahanError"></div>
      </template>

      <form @submit.prevent="submitQuickBahan()">
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qb-nama">Nama Bahan Baku <span style="color:var(--danger);">*</span></label>
          <input type="text" id="qb-nama" class="form-input" required placeholder="cth. Kain American Drill 1919">
        </div>
        <div style="margin-bottom:12px;">
          <label class="form-label" for="qb-satuan">Satuan Ukur <span style="color:var(--danger);">*</span></label>
          <input type="text" id="qb-satuan" class="form-input" required placeholder="yard / meter / roll / pak / pcs">
        </div>
        <div style="margin-bottom:20px;">
          <label class="form-label" for="qb-harga">Harga Beli Referensi (Rp) <span style="color:var(--danger);">*</span></label>
          <input type="number" id="qb-harga" class="form-input font-num" required min="0" step="1" value="0" placeholder="cth. 42000">
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;">
          <button type="button" class="btn-outline" @click="showNewBahan = false" :disabled="isSavingBahan">Batal</button>
          <button type="submit" class="btn-primary" id="btn-simpan-bahan-baru" :disabled="isSavingBahan">
            <i :class="isSavingBahan ? 'ph ph-spinner-gap spin' : 'ph ph-floppy-disk'" aria-hidden="true"></i>
            <span x-text="isSavingBahan ? 'Menyimpan...' : 'Simpan Bahan'"></span>
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
@php
  $initialBahanList = $bahans->map(fn ($b) => [
      'id' => $b->id,
      'no_bahan' => $b->no_bahan,
      'nama_bahan' => $b->nama_bahan,
      'satuan' => $b->satuan,
      'harga_beli' => (float) $b->harga_beli,
  ])->values();
  $oldItems = old('items');
@endphp

const initialBahanOptions = @json($initialBahanList);
const initialItems = @json($oldItems);

function pembelianForm() {
  let defaultItems = [{ bahan_id: '', qty: 1, harga: 0, subtotal: 0 }];
  if (Array.isArray(initialItems) && initialItems.length > 0) {
    defaultItems = initialItems.map(i => {
      const bid = String(i.bahan_id || '');
      const q = parseFloat(i.qty) || 1;
      const h = parseFloat(i.harga_satuan_saat_transaksi ?? i.harga ?? 0);
      return {
        bahan_id: bid,
        qty: q,
        harga: h,
        subtotal: q * h,
      };
    });
  }

  return {
    isSubmitting: false,
    showNewSupplier: false,
    isSavingSupplier: false,
    supplierError: '',
    showNewBahan: false,
    isSavingBahan: false,
    bahanError: '',
    bahanOptions: [...initialBahanOptions],
    fakturPreview: '',
    items: defaultItems,

    get grandTotal() {
      return this.items.reduce((s, i) => s + (i.subtotal || 0), 0);
    },
    findBahan(bid) {
      return this.bahanOptions.find(b => String(b.id) === String(bid)) || null;
    },
    getSatuan(bid) {
      const b = this.findBahan(bid);
      return b ? b.satuan : '';
    },
    onBahanChange(idx) {
      const b = this.findBahan(this.items[idx].bahan_id);
      if (b) {
        this.items[idx].harga = parseFloat(b.harga_beli) || 0;
        this.calcItem(idx);
      }
    },
    calcItem(idx) {
      const item = this.items[idx];
      item.subtotal = (parseFloat(item.qty) || 0) * (parseFloat(item.harga) || 0);
    },
    addItem() {
      this.items.push({ bahan_id: '', qty: 1, harga: 0, subtotal: 0 });
    },
    removeItem(idx) {
      if (this.items.length > 1) {
        this.items.splice(idx, 1);
      }
    },
    previewFaktur(e) {
      const f = e.target.files[0];
      if (!f) { this.fakturPreview = ''; return; }
      if (f.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar melebihi 2 MB.');
        e.target.value = '';
        this.fakturPreview = '';
        return;
      }
      this.fakturPreview = URL.createObjectURL(f);
    },
    formatNum(n) {
      return Math.round(n || 0).toLocaleString('id-ID');
    },
    openNewSupplier() {
      this.supplierError = '';
      this.showNewSupplier = true;
      this.$nextTick(() => document.getElementById('qs-nama')?.focus());
    },
    openNewBahan() {
      this.bahanError = '';
      this.showNewBahan = true;
      this.$nextTick(() => document.getElementById('qb-nama')?.focus());
    },
    async submitQuickSupplier() {
      this.supplierError = '';
      const namaEl = document.getElementById('qs-nama');
      const alamatEl = document.getElementById('qs-alamat');
      const tlpEl = document.getElementById('qs-tlp');

      const nama = (namaEl?.value || '').trim();
      if (!nama) {
        this.supplierError = 'Nama supplier wajib diisi.';
        return;
      }

      this.isSavingSupplier = true;
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('{{ route('master.supplier.quick') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({
            nama: nama,
            alamat: alamatEl?.value || '',
            tlp: tlpEl?.value || '',
          }),
        });

        const json = await res.json();
        if (res.ok && json.success) {
          const sel = document.getElementById('supplier_id');
          const opt = document.createElement('option');
          opt.value = json.supplier.id;
          opt.text = json.supplier.no_supplier + ' - ' + json.supplier.nama;
          opt.selected = true;
          sel.appendChild(opt);
          sel.value = String(json.supplier.id);

          if (namaEl) namaEl.value = '';
          if (alamatEl) alamatEl.value = '';
          if (tlpEl) tlpEl.value = '';
          this.showNewSupplier = false;
        } else {
          this.supplierError = json.message || (json.errors ? Object.values(json.errors).flat().join(', ') : 'Gagal menyimpan supplier.');
        }
      } catch (err) {
        this.supplierError = 'Terjadi gangguan koneksi atau server.';
      } finally {
        this.isSavingSupplier = false;
      }
    },
    async submitQuickBahan() {
      this.bahanError = '';
      const namaEl = document.getElementById('qb-nama');
      const satuanEl = document.getElementById('qb-satuan');
      const hargaEl = document.getElementById('qb-harga');

      const nama_bahan = (namaEl?.value || '').trim();
      const satuan = (satuanEl?.value || '').trim();
      const harga_beli = parseFloat(hargaEl?.value || '0');

      if (!nama_bahan || !satuan) {
        this.bahanError = 'Nama bahan dan satuan ukur wajib diisi.';
        return;
      }
      if (isNaN(harga_beli) || harga_beli < 0) {
        this.bahanError = 'Harga beli referensi tidak valid.';
        return;
      }

      this.isSavingBahan = true;
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('{{ route('master.bahan.quick') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ nama_bahan, satuan, harga_beli }),
        });

        const json = await res.json();
        if (res.ok && json.success) {
          const newBahan = {
            id: json.bahan.id,
            no_bahan: json.bahan.no_bahan,
            nama_bahan: json.bahan.nama_bahan,
            satuan: json.bahan.satuan,
            harga_beli: parseFloat(json.bahan.harga_beli) || 0,
          };
          this.bahanOptions.push(newBahan);

          // Auto-select on first empty row, or append a new row preselected
          let emptyIdx = this.items.findIndex(i => !i.bahan_id);
          if (emptyIdx === -1) {
            this.items.push({ bahan_id: String(newBahan.id), qty: 1, harga: newBahan.harga_beli, subtotal: newBahan.harga_beli });
          } else {
            this.items[emptyIdx].bahan_id = String(newBahan.id);
            this.items[emptyIdx].harga = newBahan.harga_beli;
            this.calcItem(emptyIdx);
          }

          if (namaEl) namaEl.value = '';
          if (satuanEl) satuanEl.value = '';
          if (hargaEl) hargaEl.value = '0';
          this.showNewBahan = false;
        } else {
          this.bahanError = json.message || (json.errors ? Object.values(json.errors).flat().join(', ') : 'Gagal menyimpan bahan baku.');
        }
      } catch (err) {
        this.bahanError = 'Terjadi gangguan koneksi atau server.';
      } finally {
        this.isSavingBahan = false;
      }
    },
  };
}
</script>
@endpush

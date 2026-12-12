@extends('layouts.simorin')
@section('title', $penjualan->no_jual . ' - Detail Pesanan')

@php
  use App\Models\Penjualan;
  use App\Support\Fmt;
  $invoiceDP = $penjualan->invoiceDP;
  $invoiceLN = $penjualan->invoicePelunasan;

  $hasPayments = (float) $penjualan->paid > 0
      || $penjualan->invoices->contains(fn ($inv) => $inv->pembayarans->isNotEmpty());
  $isTerkirim = $penjualan->isTerkirim();
  $canDelete = ! $isTerkirim && ! $hasPayments;
  $dpSudahLunas = $penjualan->isDpLunas();
  $canShip = $penjualan->canBeShipped();

  $defaultTglKirim = now()->toDateString();
  $defaultLnDue = Penjualan::defaultPelunasanDueDate($defaultTglKirim, 14);

  $badgeClass = match($penjualan->status) {
    'BELUM_BAYAR' => 'badge-belum',
    'DP_LUNAS'   => 'badge-dp',
    'LUNAS'      => 'badge-lunas',
    default      => 'badge-belum',
  };
  $badgeLabel = $penjualan->status_label;
@endphp

@section('content')
<div x-data="{
  showPayModal: false,
  showTerkirimModal: false,
  showDeleteModal: false,
  showLockInfo: false,
  isSubmittingPay: false,
  isSubmittingKirim: false,
  payType: '',
  payInvoiceId: null,
  payMax: 0,
  payRoute: '',
  payTanggal: '{{ now()->toDateString() }}',
  payJumlah: 0,
  kirimTanggal: '{{ $defaultTglKirim }}',
  kirimLnDue: '{{ $defaultLnDue }}',
  addWorkdays(dateStr, days) {
    if (!dateStr) return '';
    const parts = dateStr.split('-').map(Number);
    if (parts.length !== 3) return dateStr;
    const d = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
    let added = 0;
    while (added < days) {
      d.setUTCDate(d.getUTCDate() + 1);
      const day = d.getUTCDay();
      if (day !== 0 && day !== 6) added++;
    }
    return d.toISOString().slice(0, 10);
  },
  syncPelunasanDue() {
    this.kirimLnDue = this.addWorkdays(this.kirimTanggal, 14);
  },
  openPay(type, invoiceId, max, route) {
    this.payType = type; this.payInvoiceId = invoiceId;
    this.payMax = Number(max); this.payRoute = route;
    this.payJumlah = Number(max); this.showPayModal = true;
    this.$nextTick(() => document.getElementById('pay-jumlah')?.focus());
  }
}">

<!-- Header -->
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
  <div style="display:flex;align-items:flex-start;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('penjualan.index') }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Daftar Pesanan
    </a>
    <div>
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <h1 class="font-num" style="font-size:1.5rem;font-weight:700;">{{ $penjualan->no_jual }}</h1>
        <span id="order-status-badge" class="{{ $badgeClass }}" style="padding:4px 12px;border-radius:6px;font-size:0.75rem;font-weight:700;">{{ $badgeLabel }}</span>
        @if($isTerkirim)
        <span id="order-shipping-badge" class="badge-kirim" style="padding:4px 11px;border-radius:6px;font-size:0.75rem;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
          <i class="ph ph-truck" aria-hidden="true"></i>
          Terkirim{{ $penjualan->tgl_kirim ? ' (' . Fmt::tglPendek($penjualan->tgl_kirim) . ')' : '' }}
        </span>
        @else
        <span id="order-shipping-badge" style="padding:4px 11px;border-radius:6px;font-size:0.75rem;font-weight:600;background:var(--tint);color:var(--muted);border:1px solid var(--border);display:inline-flex;align-items:center;gap:5px;">
          <i class="ph ph-package" aria-hidden="true"></i>
          Belum Dikirim
        </span>
        @endif
      </div>
      <p style="font-size:0.8125rem;color:var(--muted);margin-top:4px;">
        <strong style="color:var(--text);">{{ $penjualan->pelanggan->nama }}</strong> ({{ $penjualan->pelanggan->no_pelanggan }})
        &bull; {{ Fmt::tgl($penjualan->tgl_jual) }}
        @if($penjualan->tgl_kirim)
        &bull; Dikirim: <strong style="color:var(--text);">{{ Fmt::tglPendek($penjualan->tgl_kirim) }}</strong>
        @endif
        &bull; Pencatat: {{ $penjualan->user->name }}
      </p>
    </div>
  </div>

  <!-- Action Toolbar -->
  <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
    <a href="{{ route('penjualan.cetak', $penjualan) }}" target="_blank" class="btn-outline" id="btn-cetak-produksi">
      <i class="ph ph-printer" aria-hidden="true"></i>
      Cetak Lembar Produksi
    </a>
    @can('admin')
      @if($canDelete)
      <button type="button" class="btn-danger" id="btn-hapus-pesanan" @click="showDeleteModal = true">
        <i class="ph ph-trash" aria-hidden="true"></i>
        Hapus Pesanan
      </button>
      @else
      <div style="position:relative;" @click.outside="showLockInfo = false" @keydown.escape.window="showLockInfo = false">
        <button type="button" class="btn-outline" id="btn-hapus-pesanan"
                @click="showLockInfo = !showLockInfo"
                :aria-expanded="showLockInfo ? 'true' : 'false'"
                style="color:var(--muted);border-color:var(--border-strong);background:var(--tint);">
          <i class="ph ph-lock-simple" aria-hidden="true"></i>
          Hapus Terkunci
          <i class="ph ph-info" style="font-size:0.9rem;color:var(--accent);" aria-hidden="true"></i>
        </button>

        <div x-show="showLockInfo" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             role="dialog"
             aria-label="Alasan penghapusan pesanan dikunci"
             style="position:absolute;top:calc(100% + 8px);right:0;z-index:50;width:min(340px, 88vw);padding:16px 18px;border-radius:10px;background:var(--card);border:1px solid var(--border-strong);box-shadow:var(--shadow-md);transform-origin:top right;">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:8px;">
            <div style="display:flex;align-items:center;gap:8px;font-size:0.8125rem;font-weight:700;color:var(--text);">
              <i class="ph-duotone ph-shield-check" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
              <span>Proteksi Integritas Keuangan</span>
            </div>
            <button type="button" @click="showLockInfo = false" aria-label="Tutup informasi"
                    style="background:none;border:none;color:var(--muted);cursor:pointer;padding:2px;">
              <i class="ph ph-x" aria-hidden="true"></i>
            </button>
          </div>
          <p style="font-size:0.78rem;color:var(--muted);line-height:1.6;">
            Pesanan <strong class="font-num" style="color:var(--text);">{{ $penjualan->no_jual }}</strong> tidak dapat dihapus karena
            @if($isTerkirim)
              sudah berstatus <strong style="color:var(--text);">Terkirim</strong>
            @else
              sudah memiliki pembayaran tercatat sebesar <strong class="font-num" style="color:var(--success);">{{ Fmt::rp($penjualan->paid) }}</strong>
            @endif
            . Aturan ini mencegah hilangnya jejak audit dan selisih pada Laporan Penjualan.
          </p>
          <p style="font-size:0.74rem;color:var(--muted);margin-top:8px;padding-top:8px;border-top:1px dashed var(--border);">
            Hanya pesanan berstatus <strong>Belum Bayar</strong> (Terbayar Rp 0) yang dapat dihapus oleh Admin.
          </p>
        </div>
      </div>
      @endif
    @endcan
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr;gap:20px;">

  <!-- Detail Item -->
  <div class="panel">
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <div style="display:flex;align-items:center;gap:8px;">
        <i class="ph-duotone ph-t-shirt" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
        <h2 style="font-weight:700;font-size:0.9375rem;">Item Pakaian Dipesan</h2>
      </div>
      <span class="font-num" style="font-size:0.78rem;color:var(--muted);">{{ $penjualan->details->count() }} item</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead>
          <tr>
            <th>Nama Item</th>
            <th>Ukuran</th>
            <th style="text-align:right;">Qty</th>
            <th style="text-align:right;">Harga Satuan</th>
            <th style="text-align:right;">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($penjualan->details as $d)
          <tr>
            <td style="font-weight:600;">{{ $d->nama_item }}</td>
            <td style="color:var(--muted);">{{ $d->ukuran ?: '-' }}</td>
            <td class="font-num" style="text-align:right;">{{ number_format($d->qty, 0, ',', '.') }}</td>
            <td class="font-num" style="text-align:right;">{{ Fmt::rp($d->harga_satuan) }}</td>
            <td class="font-num" style="text-align:right;font-weight:700;">{{ Fmt::rp($d->subtotal) }}</td>
          </tr>
          @empty
          <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--muted);">Tidak ada item</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="padding:16px 20px;background:var(--tint);border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <span style="font-size:0.8375rem;color:var(--muted);">Total Nilai Pesanan</span>
      <span class="font-num" style="font-size:1.25rem;font-weight:700;color:var(--text);">{{ Fmt::rp($penjualan->total) }}</span>
    </div>
  </div>

  <!-- Ringkasan -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:14px;">
    <div class="panel" style="padding:16px 20px;">
      <div style="font-size:0.75rem;color:var(--muted);font-weight:600;margin-bottom:6px;">Total Pesanan</div>
      <div class="font-num" style="font-size:1.2rem;font-weight:700;color:var(--text);">{{ Fmt::rp($penjualan->total) }}</div>
    </div>
    <div class="panel" id="order-paid-card" style="padding:16px 20px;">
      <div style="font-size:0.75rem;color:var(--muted);font-weight:600;margin-bottom:6px;">Sudah Terbayar</div>
      <div class="font-num" style="font-size:1.2rem;font-weight:700;color:var(--success);">{{ Fmt::rp($penjualan->paid) }}</div>
    </div>
    <div class="panel" style="padding:16px 20px;">
      <div style="font-size:0.75rem;color:var(--muted);font-weight:600;margin-bottom:6px;">Sisa Piutang</div>
      <div class="font-num" style="font-size:1.2rem;font-weight:700;color:{{ $penjualan->balance_due > 0 ? 'var(--danger)' : 'var(--success)' }};">
        {{ Fmt::rp($penjualan->balance_due) }}
      </div>
    </div>
  </div>

  <!-- 2 Kartu Invoice -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:16px;">

    <!-- Invoice DP -->
    @if($invoiceDP)
    <div class="panel" style="padding:20px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <div>
          <div style="font-size:0.75rem;color:var(--muted);font-weight:600;">Tagihan Tahap 1 - Uang Muka (DP)</div>
          <div class="font-num" style="font-weight:700;font-size:0.95rem;margin-top:4px;color:var(--text);">{{ $invoiceDP->nomor }}</div>
        </div>
        <span class="{{ $invoiceDP->status === 'LUNAS' ? 'badge-lunas' : 'badge-belum' }}"
              style="padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;white-space:nowrap;">
          {{ $invoiceDP->status === 'LUNAS' ? 'Lunas' : 'Belum Bayar' }}
        </span>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px;border-radius:8px;background:var(--tint);border:1px solid var(--border);font-size:0.8rem;margin-bottom:12px;">
        <div>
          <div style="color:var(--muted);">Nominal DP</div>
          <strong class="font-num" style="display:block;margin-top:3px;">{{ Fmt::rp($invoiceDP->jumlah) }}</strong>
        </div>
        <div>
          <div style="color:var(--muted);">Jatuh Tempo</div>
          <strong class="font-num" style="display:block;margin-top:3px;">{{ Fmt::tglPendek($invoiceDP->jatuh_tempo) }}</strong>
        </div>
        @if($invoiceDP->pembayarans->isNotEmpty())
        <div>
          <div style="color:var(--muted);">Sudah Dibayar</div>
          <strong class="font-num" style="display:block;margin-top:3px;color:var(--success);">{{ Fmt::rp($invoiceDP->totalPaid()) }}</strong>
        </div>
        <div>
          <div style="color:var(--muted);">Sisa Tagihan</div>
          <strong class="font-num" style="display:block;margin-top:3px;color:{{ $invoiceDP->sisaTagihan() > 0 ? 'var(--danger)' : 'var(--success)' }};">{{ Fmt::rp($invoiceDP->sisaTagihan()) }}</strong>
        </div>
        @endif
      </div>

      @if($invoiceDP->pembayarans->isNotEmpty())
      <div style="font-size:0.75rem;color:var(--success);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="ph ph-check-circle" aria-hidden="true"></i>
        <span>Terakhir dibayar: {{ Fmt::tglPendek($invoiceDP->pembayarans->last()->tanggal) }} ({{ Fmt::rp($invoiceDP->pembayarans->last()->jumlah) }})</span>
      </div>
      @endif

      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if(auth()->user()->role === 'admin' && $invoiceDP->status !== 'LUNAS')
        <button type="button" class="btn-primary" style="font-size:0.78rem;min-height:40px;padding:6px 14px;"
                @click="openPay('DP', {{ $invoiceDP->id }}, {{ (float) $invoiceDP->sisaTagihan() }}, '{{ route('pembayaran.store', $invoiceDP) }}')"
                id="btn-bayar-dp">
          <i class="ph ph-wallet" aria-hidden="true"></i>
          Catat Bayar DP
        </button>
        @endif
        <a href="{{ route('invoice.cetak', $invoiceDP) }}" class="btn-outline" style="font-size:0.78rem;min-height:40px;padding:6px 14px;" target="_blank">
          <i class="ph ph-printer" aria-hidden="true"></i>
          Cetak Invoice DP
        </a>
      </div>
    </div>
    @else
    <div class="panel" style="padding:20px;text-align:center;">
      <p style="color:var(--muted);font-size:0.875rem;">Invoice DP tidak ditemukan</p>
    </div>
    @endif

    <!-- Invoice Pelunasan -->
    @if($invoiceLN)
    <div class="panel" style="padding:20px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <div>
          <div style="font-size:0.75rem;color:var(--muted);font-weight:600;">Tagihan Tahap 2 - Pelunasan</div>
          <div class="font-num" style="font-weight:700;font-size:0.95rem;margin-top:4px;color:var(--text);">{{ $invoiceLN->nomor }}</div>
        </div>
        <span class="{{ $invoiceLN->status === 'LUNAS' ? 'badge-lunas' : 'badge-belum' }}"
              style="padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;white-space:nowrap;">
          {{ $invoiceLN->status === 'LUNAS' ? 'Lunas' : 'Belum Bayar' }}
        </span>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px;border-radius:8px;background:var(--tint);border:1px solid var(--border);font-size:0.8rem;margin-bottom:12px;">
        <div>
          <div style="color:var(--muted);">Nominal Pelunasan</div>
          <strong class="font-num" style="display:block;margin-top:3px;">{{ Fmt::rp($invoiceLN->jumlah) }}</strong>
        </div>
        <div>
          <div style="color:var(--muted);">Jatuh Tempo</div>
          <strong class="font-num" style="display:block;margin-top:3px;">{{ Fmt::tglPendek($invoiceLN->jatuh_tempo) }}</strong>
        </div>
        @if($invoiceLN->pembayarans->isNotEmpty())
        <div>
          <div style="color:var(--muted);">Sudah Dibayar</div>
          <strong class="font-num" style="display:block;margin-top:3px;color:var(--success);">{{ Fmt::rp($invoiceLN->totalPaid()) }}</strong>
        </div>
        <div>
          <div style="color:var(--muted);">Sisa Tagihan</div>
          <strong class="font-num" style="display:block;margin-top:3px;color:{{ $invoiceLN->sisaTagihan() > 0 ? 'var(--danger)' : 'var(--success)' }};">{{ Fmt::rp($invoiceLN->sisaTagihan()) }}</strong>
        </div>
        @endif
      </div>

      @if($invoiceLN->pembayarans->isNotEmpty())
      <div style="font-size:0.75rem;color:var(--success);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="ph ph-check-circle" aria-hidden="true"></i>
        <span>Terakhir dibayar: {{ Fmt::tglPendek($invoiceLN->pembayarans->last()->tanggal) }} ({{ Fmt::rp($invoiceLN->pembayarans->last()->jumlah) }})</span>
      </div>
      @endif
      @if($invoiceLN->status !== 'LUNAS' && ! $dpSudahLunas)
      <div style="font-size:0.75rem;color:var(--warning);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="ph ph-lock-simple" aria-hidden="true"></i>
        <span>Menunggu pelunasan Tagihan Tahap 1 (Uang Muka / DP) terlebih dahulu</span>
      </div>
      @elseif($invoiceLN->status !== 'LUNAS' && $isTerkirim)
      <div style="font-size:0.75rem;color:var(--info);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="ph ph-truck" aria-hidden="true"></i>
        <span>Barang dikirim {{ Fmt::tglPendek($penjualan->tgl_kirim) }}. Jatuh tempo pelunasan: <strong class="font-num">{{ Fmt::tglPendek($invoiceLN->jatuh_tempo) }}</strong>.</span>
      </div>
      @elseif($invoiceLN->status !== 'LUNAS' && $invoiceLN->pembayarans->isEmpty())
      <div style="font-size:0.75rem;color:var(--danger);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="ph ph-clock" aria-hidden="true"></i>
        <span>Menunggu pengiriman barang &amp; pembayaran pelunasan (maks 14 hari kerja pasca kirim)</span>
      </div>
      @endif

      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if(auth()->user()->role === 'admin' && $invoiceLN->status !== 'LUNAS')
          @if($dpSudahLunas)
          <button type="button" class="btn-primary" style="font-size:0.78rem;min-height:40px;padding:6px 14px;"
                  @click="openPay('PELUNASAN', {{ $invoiceLN->id }}, {{ (float) $invoiceLN->sisaTagihan() }}, '{{ route('pembayaran.store', $invoiceLN) }}')"
                  id="btn-bayar-ln">
            <i class="ph ph-wallet" aria-hidden="true"></i>
            Catat Pelunasan
          </button>
          @else
          <button type="button" class="btn-outline" id="btn-bayar-ln-locked" disabled
                  title="Lunasi Tagihan Tahap 1 (DP) terlebih dahulu sebelum mencatat Pelunasan"
                  style="font-size:0.78rem;min-height:40px;padding:6px 14px;">
            <i class="ph ph-lock-simple" aria-hidden="true"></i>
            Menunggu DP Lunas
          </button>
          @endif
        @endif
        <a href="{{ route('invoice.cetak', $invoiceLN) }}" class="btn-outline" style="font-size:0.78rem;min-height:40px;padding:6px 14px;" target="_blank">
          <i class="ph ph-printer" aria-hidden="true"></i>
          Cetak Invoice Pelunasan
        </a>
      </div>
    </div>
    @else
    <div class="panel" style="padding:20px;text-align:center;">
      <p style="color:var(--muted);font-size:0.875rem;">Invoice Pelunasan tidak ditemukan</p>
    </div>
    @endif

  </div>

  <!-- Pengiriman / Tandai Terkirim (BR-04: syarat cukup DP Lunas, simpan tgl_kirim + jatuh tempo pelunasan 14 hari kerja) -->
  @can('admin')
  <div class="panel" style="padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="width:42px;height:42px;border-radius:10px;background:var(--tint);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
        <i class="ph-duotone ph-truck" aria-hidden="true"></i>
      </div>
      <div>
        <div style="font-size:0.875rem;font-weight:700;">Pengiriman Pesanan ke Pelanggan</div>
        <div style="font-size:0.8rem;color:var(--muted);margin-top:2px;">
          @if($isTerkirim)
            Barang telah dikirim pada <strong class="font-num" style="color:var(--text);">{{ Fmt::tgl($penjualan->tgl_kirim) }}</strong>.
            @if((float) $penjualan->balance_due > 0)
              Sisa piutang <strong class="font-num" style="color:var(--danger);">{{ Fmt::rp($penjualan->balance_due) }}</strong> tetap terpantau hingga pelunasan selesai.
            @else
              Seluruh kewajiban pembayaran juga telah lunas.
            @endif
          @elseif($canShip)
            Tagihan Tahap 1 (DP) sudah lunas. Tandai terkirim setelah produksi dan QC selesai untuk mencatat tanggal kirim serta jatuh tempo pelunasan (14 hari kerja, fleksibel per klien).
          @else
            Pengiriman baru dapat dicatat setelah Tagihan Tahap 1 (Uang Muka / DP) berstatus Lunas.
          @endif
        </div>
      </div>
    </div>
    @if($canShip)
    <button type="button" class="btn-primary" id="btn-terkirim" @click="showTerkirimModal = true">
      <i class="ph ph-paper-plane-tilt" aria-hidden="true"></i>
      Tandai Terkirim
    </button>
    @elseif($isTerkirim)
    <span class="badge-kirim" style="padding:6px 14px;border-radius:8px;font-size:0.8rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
      <i class="ph ph-check-circle" aria-hidden="true"></i>
      Terkirim ({{ Fmt::tglPendek($penjualan->tgl_kirim) }})
    </span>
    @else
    <button type="button" class="btn-outline" id="btn-terkirim-locked" disabled>
      <i class="ph ph-lock-simple" aria-hidden="true"></i>
      Tandai Terkirim
    </button>
    @endif
  </div>
  @endcan

</div>

@can('admin')
<!-- Modal Pembayaran (Polished Payment Entry with Live Formatted Rupiah & Clean Spacing) -->
<div x-show="showPayModal" x-cloak x-transition class="modal-overlay"
     @click.self="showPayModal = false"
     @keydown.escape.window="showPayModal = false"
     role="dialog" aria-modal="true" aria-label="Catat Pembayaran" id="modal-pembayaran">
  <div class="modal-box" @click.stop style="max-width:460px;padding:24px 26px;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:11px;">
        <div style="width:42px;height:42px;border-radius:10px;background:var(--tint);color:var(--accent);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-wallet" aria-hidden="true"></i>
        </div>
        <div>
          <h2 style="font-weight:700;font-size:1.08rem;color:var(--text);">
            Catat Pembayaran <span x-text="payType === 'DP' ? 'DP' : 'Pelunasan'"></span>
          </h2>
          <p style="font-size:0.8rem;color:var(--muted);margin-top:2px;">
            Sisa tagihan aktif:
            <strong class="font-num" style="color:var(--accent);" x-text="'Rp ' + Math.round(payMax).toLocaleString('id-ID')"></strong>
          </p>
        </div>
      </div>
      <button type="button" @click="showPayModal = false" aria-label="Tutup modal pembayaran"
              style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;">
        <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
      </button>
    </div>

    <form :action="payRoute" method="POST" @submit="isSubmittingPay = true">
      @csrf
      <div style="margin-bottom:16px;">
        <label class="form-label" for="pay-tanggal">Tanggal Pembayaran <span style="color:var(--danger);">*</span></label>
        <input type="date" id="pay-tanggal" name="tanggal" class="form-input font-num" required x-model="payTanggal">
      </div>

      <div style="margin-bottom:16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
          <label class="form-label" for="pay-jumlah" style="margin-bottom:0;">Nominal Dibayar <span style="color:var(--danger);">*</span></label>
          <div style="display:flex;align-items:center;gap:6px;">
            <button type="button" @click="payJumlah = Math.max(1, Math.round(payMax / 2))"
                    x-show="payMax >= 2"
                    style="background:var(--bg);color:var(--muted);border:1px solid var(--border);border-radius:6px;padding:3px 9px;font-size:0.72rem;font-weight:600;cursor:pointer;">
              50%
            </button>
            <button type="button" @click="payJumlah = payMax"
                    style="background:var(--tint);color:var(--accent);border:1px solid var(--border);border-radius:6px;padding:3px 9px;font-size:0.72rem;font-weight:700;cursor:pointer;">
              Bayar Penuh
            </button>
          </div>
        </div>

        <div style="position:relative;display:flex;align-items:center;">
          <span style="position:absolute;left:14px;font-size:0.875rem;font-weight:700;color:var(--muted);pointer-events:none;">Rp</span>
          <input type="number" id="pay-jumlah" name="jumlah" class="form-input font-num no-spinner"
                 style="padding-left:42px;font-size:1.05rem;font-weight:700;"
                 required min="1" :max="payMax" step="any"
                 x-model.number="payJumlah"
                 :placeholder="Math.round(payMax).toString()">
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:6px;font-size:0.76rem;color:var(--muted);">
          <span>Nominal terbaca:</span>
          <strong class="font-num" style="color:var(--text);font-size:0.85rem;"
                  x-text="'Rp ' + (Number(payJumlah) > 0 ? Math.round(Number(payJumlah)).toLocaleString('id-ID') : '0')"></strong>
        </div>
      </div>

      <!-- Live Settlement Summary Box -->
      <div style="margin-bottom:22px;padding:12px 14px;border-radius:10px;border:1px solid var(--border);background:var(--tint);display:flex;align-items:center;justify-content:space-between;gap:12px;transition:background-color 200ms ease, border-color 200ms ease;"
           :style="Number(payJumlah) === payMax ? 'background:var(--success-bg);border-color:var(--success-border);color:var(--success);' : (Number(payJumlah) > payMax || Number(payJumlah) < 1 ? 'background:var(--danger-bg);border-color:var(--danger-border);color:var(--danger);' : '')">
        <div style="display:flex;align-items:center;gap:8px;min-width:0;">
          <i :class="Number(payJumlah) === payMax ? 'ph-duotone ph-seal-check' : (Number(payJumlah) > payMax || Number(payJumlah) < 1 ? 'ph ph-warning-circle' : 'ph ph-coins')"
             style="font-size:1.2rem;flex-shrink:0;" aria-hidden="true"></i>
          <div style="font-size:0.8rem;font-weight:600;line-height:1.35;"
               x-text="Number(payJumlah) === payMax ? 'Tagihan ini akan langsung lunas' : (Number(payJumlah) > payMax ? 'Nominal melebihi sisa tagihan' : (Number(payJumlah) < 1 ? 'Minimal pembayaran Rp 1' : 'Pembayaran sebagian (cicilan)'))"></div>
        </div>
        <div x-show="Number(payJumlah) >= 1 && Number(payJumlah) <= payMax" style="text-align:right;flex-shrink:0;">
          <div style="font-size:0.68rem;opacity:0.8;">Sisa tagihan</div>
          <strong class="font-num" style="font-size:0.85rem;"
                  x-text="'Rp ' + Math.max(0, Math.round(payMax - (Number(payJumlah) || 0))).toLocaleString('id-ID')"></strong>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid var(--border);">
        <button type="button" class="btn-outline" @click="showPayModal = false" id="btn-batal-bayar" :disabled="isSubmittingPay">Batal</button>
        <button type="submit" class="btn-primary" id="btn-konfirmasi-bayar" :disabled="isSubmittingPay || Number(payJumlah) < 1 || Number(payJumlah) > payMax">
          <i :class="isSubmittingPay ? 'ph ph-spinner-gap spin' : 'ph ph-check'" aria-hidden="true"></i>
          <span x-text="isSubmittingPay ? 'Menyimpan...' : 'Simpan Pembayaran'"></span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Terkirim (Tanggal Kirim + Jatuh Tempo Pelunasan 14 Hari Kerja) -->
<div x-show="showTerkirimModal" x-cloak x-transition class="modal-overlay"
     @click.self="showTerkirimModal = false"
     @keydown.escape.window="showTerkirimModal = false"
     role="dialog" aria-modal="true" aria-label="Konfirmasi Pengiriman Pesanan" id="modal-terkirim">
  <div class="modal-box" @click.stop style="max-width:460px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--info-bg);color:var(--info);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-truck" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;">Catat Pengiriman Pesanan</h2>
      </div>
      <button type="button" @click="showTerkirimModal = false" aria-label="Tutup modal pengiriman"
              style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
        <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
      </button>
    </div>
    <p style="font-size:0.83rem;color:var(--muted);line-height:1.55;margin-bottom:16px;">
      Konfirmasi pengiriman pesanan <strong class="font-num" style="color:var(--text);">{{ $penjualan->no_jual }}</strong> ke pelanggan. Status kirim terpisah dari status pembayaran sehingga sisa piutang tetap tercatat sampai lunas.
    </p>
    <form action="{{ route('penjualan.terkirim', $penjualan) }}" method="POST" @submit="isSubmittingKirim = true">
      @csrf
      @method('PATCH')
      <div style="margin-bottom:14px;">
        <label class="form-label" for="kirim-tgl">Tanggal Pengiriman <span style="color:var(--danger);">*</span></label>
        <input type="date" id="kirim-tgl" name="tgl_kirim" class="form-input font-num" required
               x-model="kirimTanggal" @change="syncPelunasanDue()">
      </div>

      @if($invoiceLN && $invoiceLN->status !== 'LUNAS')
      <div style="margin-bottom:18px;padding:12px 14px;border-radius:8px;background:var(--tint);border:1px solid var(--border);">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;">
          <label class="form-label" for="kirim-ln-jatuh-tempo" style="margin-bottom:0;">Jatuh Tempo Pelunasan <span style="color:var(--danger);">*</span></label>
          <button type="button" @click="syncPelunasanDue()"
                  style="background:var(--card);color:var(--accent);border:1px solid var(--border);border-radius:6px;padding:3px 8px;font-size:0.7rem;font-weight:700;cursor:pointer;">
            Reset +14 Hari Kerja
          </button>
        </div>
        <input type="date" id="kirim-ln-jatuh-tempo" name="ln_jatuh_tempo" class="form-input font-num" required
               x-model="kirimLnDue" :min="kirimTanggal">
        <p style="font-size:0.74rem;color:var(--muted);margin-top:6px;line-height:1.45;">
          Otomatis dihitung 14 hari kerja (Senin sampai Jumat) setelah tanggal kirim. Dapat diubah sesuai kesepakatan masing-masing klien.
        </p>
      </div>
      @endif

      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" class="btn-outline" @click="showTerkirimModal = false" :disabled="isSubmittingKirim">Batal</button>
        <button type="submit" class="btn-primary" id="btn-konfirmasi-terkirim" :disabled="isSubmittingKirim">
          <i :class="isSubmittingKirim ? 'ph ph-spinner-gap spin' : 'ph ph-check'" aria-hidden="true"></i>
          <span x-text="isSubmittingKirim ? 'Menyimpan...' : 'Ya, Tandai Terkirim'"></span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Pesanan (DEF-13) -->
<div x-show="showDeleteModal" x-cloak x-transition class="modal-overlay"
     @click.self="showDeleteModal = false"
     @keydown.escape.window="showDeleteModal = false"
     role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Pesanan">
  <div class="modal-box" @click.stop style="max-width:420px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
      <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
        <i class="ph-duotone ph-warning" aria-hidden="true"></i>
      </div>
      <h2 style="font-size:1.05rem;font-weight:700;">Hapus Transaksi Pesanan</h2>
    </div>
    <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
      Yakin ingin menghapus pesanan <strong class="font-num" style="color:var(--text);">{{ $penjualan->no_jual }}</strong> beserta seluruh rincian item dan invoice yang belum dibayar? Tindakan ini tidak dapat dibatalkan.
    </p>
    <form action="{{ route('penjualan.destroy', $penjualan) }}" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
      @csrf
      @method('DELETE')
      <button type="button" class="btn-outline" @click="showDeleteModal = false">Batal</button>
      <button type="submit" class="btn-danger" id="btn-konfirmasi-hapus-pesanan">
        <i class="ph ph-trash" aria-hidden="true"></i>
        Ya, Hapus Pesanan
      </button>
    </form>
  </div>
</div>
@endcan

</div>
@endsection

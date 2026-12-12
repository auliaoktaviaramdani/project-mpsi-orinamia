@extends('layouts.simorin')
@section('title', 'Daftar Penjualan')

@php
  use App\Support\Fmt;

  $previewData = $penjualans->map(function ($p) {
      $dp = $p->invoices->firstWhere('jenis', 'DP');
      $ln = $p->invoices->firstWhere('jenis', 'PELUNASAN');
      $hasPayments = (float) $p->paid > 0 || $p->invoices->contains(fn ($i) => $i->pembayarans->isNotEmpty());
      $canDelete = ! $p->isTerkirim() && ! $hasPayments;

      return [
          'id' => $p->id,
          'no_jual' => $p->no_jual,
          'tgl_jual' => Fmt::tgl($p->tgl_jual),
          'tgl_pendek' => Fmt::tglPendek($p->tgl_jual),
          'pelanggan_nama' => $p->pelanggan->nama,
          'pelanggan_kode' => $p->pelanggan->no_pelanggan,
          'pelanggan_tlp' => $p->pelanggan->tlp ?: '-',
          'user_name' => $p->user->name ?? '-',
          'total' => Fmt::rp($p->total),
          'paid' => Fmt::rp($p->paid),
          'balance_due' => Fmt::rp($p->balance_due),
          'has_balance' => (float) $p->balance_due > 0,
          'status' => $p->status,
          'status_label' => $p->status_label,
          'is_terkirim' => $p->isTerkirim(),
          'status_kirim_label' => $p->status_kirim_label,
          'tgl_kirim' => $p->tgl_kirim ? Fmt::tglPendek($p->tgl_kirim) : null,
          'can_delete' => $canDelete,
          'show_url' => route('penjualan.show', $p),
          'cetak_url' => route('penjualan.cetak', $p),
          'delete_url' => route('penjualan.destroy', $p),
          'details' => $p->details->map(fn ($d) => [
              'nama_item' => $d->nama_item,
              'ukuran' => $d->ukuran ?: '-',
              'qty' => number_format($d->qty, 0, ',', '.'),
              'subtotal' => Fmt::rp($d->subtotal),
          ])->values(),
          'dp' => $dp ? [
              'nomor' => $dp->nomor,
              'jumlah' => Fmt::rp($dp->jumlah),
              'jatuh_tempo' => Fmt::tglPendek($dp->jatuh_tempo),
              'status' => $dp->status,
              'cetak_url' => route('invoice.cetak', $dp),
          ] : null,
          'ln' => $ln ? [
              'nomor' => $ln->nomor,
              'jumlah' => Fmt::rp($ln->jumlah),
              'jatuh_tempo' => Fmt::tglPendek($ln->jatuh_tempo),
              'status' => $ln->status,
              'cetak_url' => route('invoice.cetak', $ln),
          ] : null,
      ];
  })->values();
@endphp

@push('styles')
<style>
  .split-workspace {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(340px, 1fr);
    gap: 20px;
    align-items: start;
  }
  .preview-sticky {
    position: sticky;
    top: 88px;
  }
  .preview-content {
    transition: opacity 220ms ease, transform 250ms var(--ease-out);
  }
  .preview-content.is-swapping {
    opacity: 0.5;
    transform: translateY(6px) scale(0.99);
  }
  @media (max-width: 1100px) {
    .split-workspace {
      grid-template-columns: 1fr;
    }
    .preview-sticky {
      position: static;
    }
  }
  .filter-pill {
    display: inline-flex; align-items: center; gap: 6px;
    min-height: 38px; padding: 6px 12px;
    border-radius: 8px; font-size: 0.78rem; font-weight: 600;
    border: 1px solid var(--border);
    background: var(--card); color: var(--muted);
    text-decoration: none; white-space: nowrap;
    transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
  }
  .filter-pill:hover { background: var(--tint); color: var(--text); }
  .filter-pill.active {
    background: var(--accent); color: var(--accent-fg); border-color: var(--accent);
  }
  .filter-count {
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    font-variant-numeric: tabular-nums;
    font-size: 0.7rem;
    padding: 1px 6px;
    border-radius: 5px;
    background: rgba(127, 127, 127, 0.14);
  }
  .filter-pill.active .filter-count {
    background: rgba(255, 255, 255, 0.22);
  }
</style>
@endpush

@section('content')
<div x-data="penjualanWorkspace()" style="display:flex;flex-direction:column;gap:18px;">

  <!-- Page Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.75rem;font-weight:600;">Daftar Penjualan</h1>
      <p style="font-size:0.8375rem;color:var(--muted);margin-top:4px;">
        Kelola pesanan pelanggan, pembayaran DP dan pelunasan, serta status pengiriman.
      </p>
    </div>
    @can('admin')
    <a href="{{ route('penjualan.create') }}" class="btn-primary" id="btn-pesanan-baru">
      <i class="ph ph-plus-circle" style="font-size:1.05rem;" aria-hidden="true"></i>
      Pesanan Baru
    </a>
    @endcan
  </div>

  <!-- Filter Status + Pencarian (Selalu tampil walau hasil filter kosong) -->
  <div class="panel" style="padding:14px 16px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;" role="navigation" aria-label="Filter status pesanan">
      @foreach(['ALL' => 'Semua', 'BELUM_BAYAR' => 'Belum Bayar', 'DP_LUNAS' => 'DP Lunas', 'LUNAS' => 'Lunas', 'TERKIRIM' => 'Terkirim'] as $val => $label)
      <a href="{{ route('penjualan.index', array_filter(['status' => $val, 'q' => $search])) }}"
         class="filter-pill {{ $status === $val ? 'active' : '' }}">
        <span>{{ $label }}</span>
        <span class="filter-count">{{ $statusCounts[$val] ?? 0 }}</span>
      </a>
      @endforeach
    </div>

    <!-- Search Form (DEF-07) -->
    <form action="{{ route('penjualan.index') }}" method="GET" style="display:flex;align-items:center;gap:8px;flex:1;min-width:240px;max-width:380px;" role="search">
      @if($status && $status !== 'ALL')
      <input type="hidden" name="status" value="{{ $status }}">
      @endif
      <div style="position:relative;flex:1;">
        <i class="ph ph-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:1rem;pointer-events:none;" aria-hidden="true"></i>
        <input type="search" name="q" id="search-penjualan" value="{{ $search }}"
               class="form-input" style="min-height:40px;padding-left:36px;padding-right:12px;font-size:0.8125rem;"
               placeholder="Cari No. Pesanan atau pelanggan..."
               aria-label="Cari pesanan berdasarkan nomor pesanan atau nama pelanggan">
      </div>
      <button type="submit" class="btn-outline" id="btn-cari-penjualan" style="min-height:40px;padding:6px 14px;font-size:0.8rem;">
        Cari
      </button>
      @if($search !== '' || $status !== 'ALL')
      <a href="{{ route('penjualan.index') }}" class="btn-outline" style="min-height:40px;padding:6px 10px;font-size:0.8rem;" title="Reset filter & pencarian" aria-label="Reset filter">
        <i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i>
      </a>
      @endif
    </form>
  </div>

  @if($penjualans->isEmpty())
  <!-- Contextual Empty State -->
  <div class="panel" style="padding:56px 24px;text-align:center;" id="empty-state">
    <i class="ph-duotone ph-receipt" style="font-size:3rem;color:var(--muted);display:block;margin-bottom:14px;" aria-hidden="true"></i>
    @if($search !== '' || $status !== 'ALL')
      <p class="font-editorial" style="font-size:1.35rem;font-weight:600;margin-bottom:6px;">Pesanan Tidak Ditemukan</p>
      <p style="font-size:0.8375rem;color:var(--muted);max-width:400px;margin:0 auto 20px;">
        Tidak ada pesanan yang cocok dengan kata kunci <strong style="color:var(--text);">{{ $search ?: 'filter aktif' }}</strong>.
      </p>
      <a href="{{ route('penjualan.index') }}" class="btn-outline">
        <i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i>
        Tampilkan Semua Pesanan
      </a>
    @else
      <p class="font-editorial" style="font-size:1.35rem;font-weight:600;margin-bottom:6px;">Belum Ada Pesanan</p>
      <p style="font-size:0.8375rem;color:var(--muted);max-width:380px;margin:0 auto 20px;">
        Catat pesanan pakaian pelanggan untuk menerbitkan Invoice DP dan Invoice Pelunasan secara otomatis.
      </p>
      @can('admin')
      <a href="{{ route('penjualan.create') }}" class="btn-primary">
        <i class="ph ph-plus-circle" aria-hidden="true"></i>
        Buat Pesanan Pertama
      </a>
      @endcan
    @endif
  </div>
  @else

  <!-- DEF-07: 60/40 Split View Workspace -->
  <div class="split-workspace" id="split-penjualan">

    <!-- LEFT 60%: Orders List -->
    <div style="display:flex;flex-direction:column;gap:14px;min-width:0;">
      <div class="panel" style="overflow-x:auto;" id="tabel-penjualan">
        <table class="tbl">
          <thead>
            <tr>
              <th>No. Pesanan</th>
              <th>Pelanggan</th>
              <th style="text-align:right;">Total &amp; Sisa</th>
              <th>Status</th>
              <th style="text-align:center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($penjualans as $p)
            @php
              $badgeClass = match($p->status) {
                'BELUM_BAYAR' => 'badge-belum',
                'DP_LUNAS'   => 'badge-dp',
                'LUNAS'      => 'badge-lunas',
                default      => 'badge-belum',
              };
            @endphp
            <tr style="cursor:pointer;"
                :class="{ 'row-selected': selected && selected.id === {{ $p->id }} }"
                @click="selectOrder({{ $p->id }})"
                tabindex="0"
                @keydown.enter="selectOrder({{ $p->id }})">
              <td>
                <a href="{{ route('penjualan.show', $p) }}" class="font-num" style="font-weight:700;color:var(--accent);text-decoration:none;font-size:0.82rem;display:block;"
                   @click.stop>
                  {{ $p->no_jual }}
                </a>
                <span class="font-num" style="font-size:0.72rem;color:var(--muted);">{{ Fmt::tglPendek($p->tgl_jual) }}</span>
              </td>
              <td>
                <div style="font-weight:600;font-size:0.8375rem;">{{ $p->pelanggan->nama }}</div>
                <div class="font-num" style="font-size:0.72rem;color:var(--muted);">{{ $p->pelanggan->no_pelanggan }}</div>
              </td>
              <td style="text-align:right;">
                <div class="font-num" style="font-weight:700;font-size:0.82rem;color:var(--text);">{{ Fmt::rp($p->total) }}</div>
                <div class="font-num" style="font-size:0.72rem;color:{{ $p->balance_due > 0 ? 'var(--danger)' : 'var(--success)' }};">
                  {{ $p->balance_due > 0 ? 'Sisa ' . Fmt::rp($p->balance_due) : 'Terbayar penuh' }}
                </div>
              </td>
              <td>
                <div style="display:flex;flex-direction:column;align-items:flex-start;gap:4px;">
                  <span class="{{ $badgeClass }}" style="padding:3px 9px;border-radius:6px;font-size:0.7rem;font-weight:700;white-space:nowrap;">
                    {{ $p->status_label }}
                  </span>
                  @if($p->isTerkirim())
                  <span class="badge-kirim" style="padding:2px 8px;border-radius:5px;font-size:0.65rem;font-weight:700;white-space:nowrap;display:inline-flex;align-items:center;gap:4px;">
                    <i class="ph ph-truck" aria-hidden="true"></i>
                    Terkirim
                  </span>
                  @endif
                </div>
              </td>
              <td style="text-align:center;" @click.stop>
                <a href="{{ route('penjualan.show', $p) }}" class="btn-outline" style="font-size:0.75rem;min-height:36px;padding:4px 10px;">
                  Detail
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($penjualans->hasPages())
      <div style="display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;">
        <a href="{{ $penjualans->previousPageUrl() }}" class="page-link {{ $penjualans->onFirstPage() ? 'disabled' : '' }}" aria-label="Halaman sebelumnya">&laquo;</a>
        @foreach($penjualans->getUrlRange(1, $penjualans->lastPage()) as $page => $url)
        <a href="{{ $url }}" class="page-link {{ $penjualans->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        <a href="{{ $penjualans->nextPageUrl() }}" class="page-link {{ ! $penjualans->hasMorePages() ? 'disabled' : '' }}" aria-label="Halaman berikutnya">&raquo;</a>
      </div>
      @endif
    </div>

    <!-- RIGHT 40%: Quick Detail Preview Panel -->
    <aside class="panel preview-sticky" id="preview-panel" style="padding:20px;" aria-label="Pratinjau Cepat Pesanan">
      <template x-if="selected">
        <div class="preview-content" :class="{ 'is-swapping': previewSwapping }" style="display:flex;flex-direction:column;gap:16px;">
          <!-- Header -->
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            <div>
              <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--muted);">Pratinjau Pesanan</div>
              <div class="font-num" style="font-size:1.15rem;font-weight:700;color:var(--text);margin-top:2px;" x-text="selected.no_jual"></div>
              <div style="font-size:0.78rem;color:var(--muted);margin-top:2px;" x-text="selected.tgl_jual"></div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:5px;">
              <span style="padding:4px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;white-space:nowrap;"
                    :class="statusClass(selected.status)" x-text="selected.status_label"></span>
              <span x-show="selected.is_terkirim" class="badge-kirim"
                    style="padding:3px 8px;border-radius:5px;font-size:0.66rem;font-weight:700;white-space:nowrap;display:inline-flex;align-items:center;gap:4px;">
                <i class="ph ph-truck" aria-hidden="true"></i>
                <span x-text="selected.tgl_kirim ? 'Terkirim (' + selected.tgl_kirim + ')' : 'Terkirim'"></span>
              </span>
            </div>
          </div>

          <!-- Customer -->
          <div style="display:flex;align-items:center;gap:10px;padding:12px;border-radius:8px;background:var(--tint);border:1px solid var(--border);">
            <div style="width:36px;height:36px;border-radius:8px;background:var(--card);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1.1rem;flex-shrink:0;">
              <i class="ph-duotone ph-buildings" aria-hidden="true"></i>
            </div>
            <div style="min-width:0;">
              <div style="font-weight:700;font-size:0.875rem;color:var(--text);" x-text="selected.pelanggan_nama"></div>
              <div class="font-num" style="font-size:0.72rem;color:var(--muted);" x-text="selected.pelanggan_kode + ' | Telp: ' + selected.pelanggan_tlp"></div>
            </div>
          </div>

          <!-- Financial Summary -->
          <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:8px;">
            <div style="padding:10px;border-radius:8px;background:var(--bg);border:1px solid var(--border);">
              <div style="font-size:0.68rem;color:var(--muted);font-weight:600;">Total</div>
              <div class="font-num" style="font-size:0.8rem;font-weight:700;color:var(--text);margin-top:3px;" x-text="selected.total"></div>
            </div>
            <div style="padding:10px;border-radius:8px;background:var(--bg);border:1px solid var(--border);">
              <div style="font-size:0.68rem;color:var(--muted);font-weight:600;">Terbayar</div>
              <div class="font-num" style="font-size:0.8rem;font-weight:700;color:var(--success);margin-top:3px;" x-text="selected.paid"></div>
            </div>
            <div style="padding:10px;border-radius:8px;background:var(--bg);border:1px solid var(--border);">
              <div style="font-size:0.68rem;color:var(--muted);font-weight:600;">Sisa</div>
              <div class="font-num" style="font-size:0.8rem;font-weight:700;margin-top:3px;"
                   :style="selected.has_balance ? 'color:var(--danger)' : 'color:var(--success)'"
                   x-text="selected.balance_due"></div>
            </div>
          </div>

          <!-- Items list -->
          <div>
            <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);margin-bottom:8px;">
              Rincian Item (<span class="font-num" x-text="selected.details.length"></span>)
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;max-height:150px;overflow-y:auto;">
              <template x-for="(d, idx) in selected.details" :key="idx">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:0.8rem;padding:8px 10px;border-radius:6px;background:var(--bg);border:1px solid var(--border);">
                  <div style="min-width:0;">
                    <div style="font-weight:600;color:var(--text);" x-text="d.nama_item"></div>
                    <div style="font-size:0.7rem;color:var(--muted);" x-text="'Ukuran: ' + d.ukuran + ' | Qty: ' + d.qty + ' pcs'"></div>
                  </div>
                  <span class="font-num" style="font-weight:600;font-size:0.78rem;color:var(--text);" x-text="d.subtotal"></span>
                </div>
              </template>
            </div>
          </div>

          <!-- 2 Termin Invoices -->
          <div>
            <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);margin-bottom:8px;">
              Status 2 Termin Invoice
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
              <template x-if="selected.dp">
                <div style="padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);">
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:4px;">
                    <span style="font-size:0.7rem;font-weight:700;color:var(--accent);">Termin I (DP)</span>
                    <span style="font-size:0.65rem;font-weight:700;padding:2px 6px;border-radius:4px;"
                          :class="selected.dp.status === 'LUNAS' ? 'badge-lunas' : 'badge-belum'"
                          x-text="selected.dp.status === 'LUNAS' ? 'Lunas' : 'Belum'"></span>
                  </div>
                  <div class="font-num" style="font-size:0.78rem;font-weight:700;margin-top:4px;" x-text="selected.dp.jumlah"></div>
                  <div class="font-num" style="font-size:0.68rem;color:var(--muted);margin-top:2px;" x-text="'JT: ' + selected.dp.jatuh_tempo"></div>
                  <a :href="selected.dp.cetak_url" target="_blank" style="display:inline-flex;align-items:center;gap:4px;font-size:0.72rem;font-weight:600;color:var(--accent);text-decoration:none;margin-top:6px;">
                    <i class="ph ph-printer" aria-hidden="true"></i> Cetak DP
                  </a>
                </div>
              </template>
              <template x-if="selected.ln">
                <div style="padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);">
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:4px;">
                    <span style="font-size:0.7rem;font-weight:700;color:var(--muted);">Termin II</span>
                    <span style="font-size:0.65rem;font-weight:700;padding:2px 6px;border-radius:4px;"
                          :class="selected.ln.status === 'LUNAS' ? 'badge-lunas' : 'badge-belum'"
                          x-text="selected.ln.status === 'LUNAS' ? 'Lunas' : 'Belum'"></span>
                  </div>
                  <div class="font-num" style="font-size:0.78rem;font-weight:700;margin-top:4px;" x-text="selected.ln.jumlah"></div>
                  <div class="font-num" style="font-size:0.68rem;color:var(--muted);margin-top:2px;" x-text="'JT: ' + selected.ln.jatuh_tempo"></div>
                  <a :href="selected.ln.cetak_url" target="_blank" style="display:inline-flex;align-items:center;gap:4px;font-size:0.72rem;font-weight:600;color:var(--accent);text-decoration:none;margin-top:6px;">
                    <i class="ph ph-printer" aria-hidden="true"></i> Cetak Pelunasan
                  </a>
                </div>
              </template>
            </div>
          </div>

          <!-- Actions -->
          <div style="display:flex;flex-direction:column;gap:8px;padding-top:10px;border-top:1px dashed var(--border);">
            <a :href="selected.show_url" class="btn-primary" style="width:100%;">
              <i class="ph ph-arrow-square-out" aria-hidden="true"></i>
              @can('admin')
                Buka Detail &amp; Catat Pembayaran
              @else
                Lihat Rincian Pesanan
              @endcan
            </a>
            <div style="display:flex;gap:8px;">
              <a :href="selected.cetak_url" target="_blank" class="btn-outline" style="flex:1;font-size:0.78rem;">
                <i class="ph ph-printer" aria-hidden="true"></i>
                Lembar Produksi
              </a>
              @can('admin')
              <button type="button" class="btn-danger" style="font-size:0.78rem;"
                      :disabled="!selected.can_delete"
                      :title="selected.can_delete ? 'Hapus pesanan ini' : 'Tidak bisa dihapus karena sudah ada pembayaran atau Terkirim'"
                      @click="if (selected.can_delete) openDelete(selected)">
                <i :class="selected.can_delete ? 'ph ph-trash' : 'ph ph-lock-simple'" aria-hidden="true"></i>
                Hapus
              </button>
              @endcan
            </div>
          </div>
        </div>
      </template>
    </aside>

  </div>
  @endif

  @can('admin')
  <!-- Modal Konfirmasi Hapus Pesanan -->
  <div x-show="deleteModal" x-cloak class="modal-overlay" @click.self="deleteModal = false" @keydown.escape.window="deleteModal = false" role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Pesanan">
    <div class="modal-box" @click.stop style="max-width:420px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-warning" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;">Hapus Transaksi Pesanan</h2>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
        Yakin ingin menghapus pesanan <strong class="font-num" style="color:var(--text);" x-text="deleteTarget?.no_jual"></strong> beserta seluruh item dan invoice terkait? Tindakan ini tidak dapat dibatalkan.
      </p>
      <form :action="deleteTarget?.delete_url" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
        @csrf @method('DELETE')
        <button type="button" class="btn-outline" @click="deleteModal = false">Batal</button>
        <button type="submit" class="btn-danger" id="btn-konfirmasi-hapus-penjualan">
          <i class="ph ph-trash" aria-hidden="true"></i> Ya, Hapus Pesanan
        </button>
      </form>
    </div>
  </div>
  @endcan

</div>
@endsection

@push('scripts')
<script>
const ordersData = @json($previewData);

function penjualanWorkspace() {
  return {
    orders: ordersData,
    selected: ordersData.length > 0 ? ordersData[0] : null,
    previewSwapping: false,
    deleteModal: false,
    deleteTarget: null,

    selectOrder(id) {
      const found = this.orders.find(o => o.id === id);
      if (!found || (this.selected && this.selected.id === found.id)) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        this.selected = found;
        return;
      }
      this.previewSwapping = true;
      setTimeout(() => {
        this.selected = found;
        this.previewSwapping = false;
      }, 130);
    },
    statusClass(status) {
      return {
        'BELUM_BAYAR': 'badge-belum',
        'DP_LUNAS': 'badge-dp',
        'LUNAS': 'badge-lunas',
        'TERKIRIM': 'badge-kirim',
      }[status] || 'badge-belum';
    },
    openDelete(order) {
      this.deleteTarget = order;
      this.deleteModal = true;
    },
  };
}
</script>
@endpush

@extends('layouts.simorin')
@section('title', 'Pembelian Bahan Baku')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteNo: '', openDelete(url, no) { this.deleteUrl = url; this.deleteNo = no; this.deleteModal = true; },
  fakturModal: false, fakturUrl: '', fakturNo: '', openFaktur(url, no) { this.fakturUrl = url; this.fakturNo = no; this.fakturModal = true; } }">

  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.75rem;font-weight:600;">Pembelian Bahan Baku</h1>
    </div>
    @can('admin')
    <a href="{{ route('pembelian.create') }}" class="btn-primary" id="btn-pembelian-baru">
      <i class="ph ph-plus-circle" style="font-size:1.05rem;" aria-hidden="true"></i>
      Catat Pembelian
    </a>
    @endcan
  </div>

  <!-- Pencarian (Revisi #14) -->
  <div class="panel" style="padding:14px 16px;margin-bottom:16px;">
    <form action="{{ route('pembelian.index') }}" method="GET" style="display:flex;align-items:center;gap:8px;max-width:420px;" role="search">
      <div style="position:relative;flex:1;">
        <i class="ph ph-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:1rem;pointer-events:none;" aria-hidden="true"></i>
        <input type="search" name="q" id="search-pembelian" value="{{ $search }}"
               class="form-input" style="min-height:40px;padding-left:36px;padding-right:12px;font-size:0.8125rem;"
               placeholder="Cari No. Beli, No. Faktur, atau supplier..."
               aria-label="Cari pembelian berdasarkan nomor beli, nomor faktur, atau supplier">
      </div>
      <button type="submit" class="btn-outline" id="btn-cari-pembelian" style="min-height:40px;padding:6px 14px;font-size:0.8rem;">Cari</button>
      @if($search !== '')
      <a href="{{ route('pembelian.index') }}" class="btn-outline" style="min-height:40px;padding:6px 10px;font-size:0.8rem;" title="Reset pencarian" aria-label="Reset pencarian">
        <i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i>
      </a>
      @endif
    </form>
  </div>

  @if($pembelians->isEmpty())
  <div class="panel" style="padding:64px 24px;text-align:center;">
    <i class="ph-duotone ph-shopping-bag" style="font-size:3rem;color:var(--muted);display:block;margin-bottom:14px;" aria-hidden="true"></i>
    @if($search !== '')
    <p class="font-editorial" style="font-size:1.375rem;font-weight:600;margin-bottom:8px;">Pembelian Tidak Ditemukan</p>
    <p style="font-size:0.8375rem;color:var(--muted);max-width:400px;margin:0 auto 20px;">
      Tidak ada pembelian yang cocok dengan kata kunci <strong style="color:var(--text);">{{ $search }}</strong>.
    </p>
    <a href="{{ route('pembelian.index') }}" class="btn-outline">
      <i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i>
      Tampilkan Semua Pembelian
    </a>
    @else
    <p class="font-editorial" style="font-size:1.375rem;font-weight:600;margin-bottom:8px;">Belum Ada Pembelian Bahan</p>
    <p style="font-size:0.8375rem;color:var(--muted);max-width:360px;margin:0 auto 20px;">
      Catat pembelian bahan baku dari supplier untuk melacak pengeluaran produksi dan snapshot HPP.
    </p>
    @can('admin')
    <a href="{{ route('pembelian.create') }}" class="btn-primary">
      <i class="ph ph-plus-circle" aria-hidden="true"></i>
      Catat Pembelian Pertama
    </a>
    @endcan
    @endif
  </div>
  @else
  <div class="panel" style="overflow-x:auto;">
    <table class="tbl">
      <thead>
        <tr>
          <th>No. Beli</th>
          <th>No. Faktur</th>
          <th style="text-align:center;">Faktur</th>
          <th>Supplier</th>
          <th>Tgl. Beli</th>
          <th>Dicatat</th>
          <th style="text-align:right;">Total Beli</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pembelians as $p)
        <tr>
          <td>
            <a href="{{ route('pembelian.show', $p) }}" class="font-num"
               style="font-weight:700;color:var(--accent);text-decoration:none;font-size:0.8125rem;">
              {{ $p->no_beli }}
            </a>
          </td>
          <td class="font-num" style="font-size:0.8rem;color:var(--muted);">{{ $p->no_faktur ?: '-' }}</td>
          <td style="text-align:center;">
            @if($p->foto_faktur)
            <button type="button" class="badge-lunas" id="btn-lihat-faktur-{{ $p->id }}"
                    style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;cursor:pointer;"
                    @click="openFaktur('{{ $p->foto_faktur_url }}', '{{ $p->no_beli }}')"
                    aria-label="Lihat bukti faktur {{ $p->no_beli }}">
              <i class="ph ph-file-image" aria-hidden="true"></i> Lihat
            </button>
            @else
            <span style="color:var(--muted);">-</span>
            @endif
          </td>
          <td style="font-weight:600;font-size:0.8375rem;">{{ $p->supplier->nama }}</td>
          <td class="font-num" style="font-size:0.8rem;white-space:nowrap;">{{ \App\Support\Fmt::tglPendek($p->tgl_beli) }}</td>
          <td class="font-num" style="font-size:0.75rem;color:var(--muted);white-space:nowrap;">{{ $p->created_at->format('d/m/Y H:i') }}</td>
          <td class="font-num" style="text-align:right;font-weight:700;">{{ \App\Support\Fmt::rp($p->total_beli) }}</td>
          <td style="text-align:center;white-space:nowrap;">
            <div style="display:inline-flex;align-items:center;gap:6px;">
              <a href="{{ route('pembelian.show', $p) }}" class="btn-outline" style="font-size:0.75rem;min-height:36px;padding:4px 10px;">
                Detail
              </a>
              @can('admin')
              <button type="button" class="btn-danger" style="font-size:0.75rem;min-height:36px;padding:4px 10px;"
                      id="btn-hapus-pembelian-{{ $p->id }}"
                      @click="openDelete('{{ route('pembelian.destroy', $p) }}', '{{ $p->no_beli }}')"
                      title="Hapus transaksi pembelian">
                <i class="ph ph-trash" aria-hidden="true"></i>
                Hapus
              </button>
              @endcan
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($pembelians->hasPages())
  <div style="display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;margin-top:16px;">
    <a href="{{ $pembelians->previousPageUrl() }}" class="page-link {{ $pembelians->onFirstPage() ? 'disabled' : '' }}">&laquo;</a>
    @foreach($pembelians->getUrlRange(1, $pembelians->lastPage()) as $page => $url)
    <a href="{{ $url }}" class="page-link {{ $pembelians->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
    @endforeach
    <a href="{{ $pembelians->nextPageUrl() }}" class="page-link {{ ! $pembelians->hasMorePages() ? 'disabled' : '' }}">&raquo;</a>
  </div>
  @endif
  @endif

  <!-- Modal Preview Bukti Faktur (Revisi #9) -->
  <div x-show="fakturModal" x-cloak class="modal-overlay" @click.self="fakturModal = false" @keydown.escape.window="fakturModal = false"
       role="dialog" aria-modal="true" aria-label="Preview Bukti Faktur" id="modal-preview-faktur">
    <div class="modal-box" @click.stop style="max-width:720px;">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
        <div style="display:flex;align-items:center;gap:8px;">
          <i class="ph-duotone ph-receipt" style="font-size:1.25rem;color:var(--accent);" aria-hidden="true"></i>
          <h2 style="font-size:1.05rem;font-weight:700;">Bukti Faktur <span class="font-num" style="color:var(--accent);" x-text="fakturNo"></span></h2>
        </div>
        <button type="button" @click="fakturModal = false" aria-label="Tutup preview"
                style="background:none;border:none;cursor:pointer;color:var(--muted);width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
          <i class="ph ph-x" style="font-size:1.1rem;" aria-hidden="true"></i>
        </button>
      </div>
      <div style="text-align:center;max-height:70vh;overflow:auto;">
        <img :src="fakturUrl" alt="Bukti faktur" style="max-width:100%;border:1px solid var(--border);border-radius:8px;">
      </div>
      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
        <a :href="fakturUrl" target="_blank" rel="noopener" class="btn-outline">
          <i class="ph ph-arrow-square-out" aria-hidden="true"></i> Buka ukuran penuh
        </a>
        <button type="button" class="btn-primary" @click="fakturModal = false">Tutup</button>
      </div>
    </div>
  </div>

  @can('admin')
  <!-- Modal Konfirmasi Hapus Pembelian (DEF-13) -->
  <div x-show="deleteModal" x-cloak class="modal-overlay" @click.self="deleteModal = false" @keydown.escape.window="deleteModal = false" role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Pembelian">
    <div class="modal-box" @click.stop style="max-width:420px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-warning" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;">Hapus Transaksi Pembelian</h2>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
        Apakah Anda yakin ingin menghapus transaksi pembelian <strong class="font-num" style="color:var(--text);" x-text="deleteNo"></strong> beserta seluruh rincian bahannya? Tindakan ini tidak dapat dibatalkan.
      </p>
      <form :action="deleteUrl" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
        @csrf
        @method('DELETE')
        <button type="button" class="btn-outline" @click="deleteModal = false">Batal</button>
        <button type="submit" class="btn-danger" id="btn-konfirmasi-hapus-pembelian">
          <i class="ph ph-trash" aria-hidden="true"></i>
          Ya, Hapus Pembelian
        </button>
      </form>
    </div>
  </div>
  @endcan

</div>
@endsection
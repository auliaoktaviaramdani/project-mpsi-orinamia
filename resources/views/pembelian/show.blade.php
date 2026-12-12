@extends('layouts.simorin')
@section('title', 'Detail Pembelian - ' . $pembelian->no_beli)

@php use App\Support\Fmt; @endphp

@section('content')
<div x-data="{ showDeleteModal: false }">

  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <div style="display:flex;align-items:flex-start;gap:12px;flex-wrap:wrap;">
      <a href="{{ route('pembelian.index') }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
        <i class="ph ph-arrow-left" aria-hidden="true"></i>
        Kembali
      </a>
      <div>
        <h1 class="font-num" style="font-size:1.5rem;font-weight:700;">{{ $pembelian->no_beli }}</h1>
        <p style="font-size:0.8125rem;color:var(--muted);margin-top:4px;">
          Supplier: <strong style="color:var(--text);">{{ $pembelian->supplier->nama }}</strong>
          @if($pembelian->no_faktur) &bull; Faktur: <span class="font-num">{{ $pembelian->no_faktur }}</span> @endif
          &bull; Tgl. Beli: {{ Fmt::tgl($pembelian->tgl_beli) }}
          &bull; Dicatat: {{ $pembelian->created_at->format('d/m/Y H:i') }}
          &bull; Oleh: {{ $pembelian->user->name }}
        </p>
      </div>
    </div>

    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('pembelian.cetak', $pembelian) }}" class="btn-primary" target="_blank" id="btn-cetak-pembelian">
        <i class="ph ph-printer" style="font-size:1.05rem;" aria-hidden="true"></i>
        Cetak Bukti
      </a>
      @can('owner')
      <a href="{{ route('pembelian.edit', $pembelian) }}" class="btn-outline" id="btn-edit-pembelian">
        <i class="ph ph-pencil-simple" aria-hidden="true"></i>
        Edit
      </a>
      <button type="button" class="btn-danger" id="btn-hapus-pembelian" @click="showDeleteModal = true">
        <i class="ph ph-trash" aria-hidden="true"></i>
        Hapus Pembelian
      </button>
      @endcan
    </div>
  </div>

  <div class="panel" style="overflow-x:auto;">
    <table class="tbl">
      <thead>
        <tr>
          <th>Bahan Baku</th>
          <th>Satuan</th>
          <th style="text-align:right;">Qty</th>
          <th style="text-align:right;">Harga Saat Transaksi</th>
          <th style="text-align:right;">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pembelian->details as $d)
        <tr>
          <td>
            <div style="font-weight:600;">{{ $d->bahan->nama_bahan }}</div>
            <div class="font-num" style="font-size:0.75rem;color:var(--muted);">{{ $d->bahan->no_bahan }}</div>
          </td>
          <td style="color:var(--muted);">{{ $d->bahan->satuan }}</td>
          <td class="font-num" style="text-align:right;">{{ number_format($d->qty, 2, ',', '.') }}</td>
          <td class="font-num" style="text-align:right;">{{ Fmt::rp($d->harga_satuan_saat_transaksi) }}</td>
          <td class="font-num" style="text-align:right;font-weight:700;">{{ Fmt::rp($d->subtotal) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div style="padding:16px 20px;background:var(--tint);border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <span style="font-size:0.8375rem;color:var(--muted);">Total Pembelian</span>
      <span class="font-num" style="font-size:1.25rem;font-weight:700;color:var(--accent);">{{ Fmt::rp($pembelian->total_beli) }}</span>
    </div>
  </div>

  <!-- Revisi #9: Bukti Faktur -->
  <div class="panel" style="margin-top:20px;padding:20px;">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
      <i class="ph-duotone ph-receipt" style="font-size:1.15rem;color:var(--accent);" aria-hidden="true"></i>
      <h2 style="font-weight:700;font-size:0.9375rem;">Bukti Faktur</h2>
    </div>
    @if($pembelian->foto_faktur)
      <a href="{{ $pembelian->foto_faktur_url }}" target="_blank" rel="noopener" title="Buka ukuran penuh">
        <img src="{{ $pembelian->foto_faktur_url }}" alt="Bukti faktur {{ $pembelian->no_beli }}"
             style="max-width:100%;max-height:420px;border:1px solid var(--border);border-radius:8px;">
      </a>
    @else
      <p style="font-size:0.8375rem;color:var(--muted);">
        Belum ada bukti faktur yang diunggah.
        @can('owner')
        <a href="{{ route('pembelian.edit', $pembelian) }}" style="color:var(--accent);font-weight:600;">Unggah sekarang</a>
        @endcan
      </p>
    @endif
  </div>

  @can('owner')
  <!-- Modal Konfirmasi Hapus Pembelian (DEF-13) -->
  <div x-show="showDeleteModal" x-cloak class="modal-overlay" @click.self="showDeleteModal = false" @keydown.escape.window="showDeleteModal = false" role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Pembelian">
    <div class="modal-box" @click.stop style="max-width:420px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-warning" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;">Hapus Transaksi Pembelian</h2>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
        Apakah Anda yakin ingin menghapus transaksi pembelian <strong class="font-num" style="color:var(--text);">{{ $pembelian->no_beli }}</strong> beserta seluruh item bahannya? Tindakan ini tidak dapat dibatalkan.
      </p>
      <form action="{{ route('pembelian.destroy', $pembelian) }}" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
        @csrf
        @method('DELETE')
        <button type="button" class="btn-outline" @click="showDeleteModal = false">Batal</button>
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

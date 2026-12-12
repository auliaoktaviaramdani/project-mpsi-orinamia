@extends('layouts.simorin')
@section('title', 'Laporan Keuangan & Operasional')

@php
  use App\Support\Fmt;

  $totalNominal = 0;
  $totalBayar = 0;
  $totalSisa = 0;

  if ($jenis === 'penjualan') {
      $totalNominal = $rows->sum('total');
      $totalBayar = $rows->sum('paid');
      $totalSisa = $rows->sum('balance_due');
  } elseif ($jenis === 'pembelian') {
      $totalNominal = $rows->sum('total_beli');
  } elseif ($jenis === 'piutang') {
      $totalNominal = $rows->sum('total');
      $totalBayar = $rows->sum('paid');
      $totalSisa = $rows->sum('balance_due');
  }
@endphp

@section('content')
<div style="max-width:1240px;margin:0 auto;display:flex;flex-direction:column;gap:22px;">

  <!-- Page Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.75rem;font-weight:600;color:var(--text);letter-spacing:-0.01em;">
        Laporan Keuangan &amp; Operasional
      </h1>
      <p style="font-size:0.875rem;color:var(--muted);margin-top:4px;">
        Rekapitulasi transaksi penjualan busana, pengeluaran bahan baku, dan monitoring piutang aktif.
      </p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
      <a href="{{ route('laporan.show', array_filter(['jenis' => $jenis, 'dari' => $dari, 'sampai' => $sampai, 'q' => $search])) }}"
         target="_blank"
         class="btn-outline"
         id="btn-cetak-laporan"
         style="font-size:0.8125rem;">
        <i class="ph ph-printer" style="font-size:1.05rem;" aria-hidden="true"></i>
        Cetak Dokumen Laporan
      </a>
    </div>
  </div>

  <!-- Filter Surface Panel -->
  <div class="panel" style="padding:20px 24px;">
    <form action="{{ route('laporan.index') }}" method="GET" x-data="{ loading: false }" @submit="loading = true">
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(210px, 1fr));gap:16px;align-items:flex-end;">

        <!-- Jenis Laporan -->
        <div>
          <label class="form-label" for="jenis">Jenis Laporan</label>
          <select id="jenis" name="jenis" class="form-input" style="font-weight:500;">
            <option value="penjualan" {{ $jenis === 'penjualan' ? 'selected' : '' }}>Rekap Penjualan Busana</option>
            @if(in_array('pembelian', $jenisTersedia))
            <option value="pembelian" {{ $jenis === 'pembelian' ? 'selected' : '' }}>Rekap Pembelian Bahan Baku</option>
            @endif
            <option value="piutang" {{ $jenis === 'piutang' ? 'selected' : '' }}>Monitoring Piutang Pelanggan</option>
          </select>
        </div>

        <!-- Periode Dari -->
        <div>
          <label class="form-label" for="dari">Dari Tanggal</label>
          <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-input font-num" required>
        </div>

        <!-- Periode Sampai -->
        <div>
          <label class="form-label" for="sampai">Sampai Tanggal</label>
          <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-input font-num" required>
        </div>

        <!-- Pencarian (Revisi #14) -->
        <div>
          <label class="form-label" for="q">Cari</label>
          <div style="position:relative;">
            <i class="ph ph-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:1rem;pointer-events:none;" aria-hidden="true"></i>
            <input type="search" id="q" name="q" value="{{ $search }}" class="form-input"
                   style="padding-left:36px;" placeholder="No. transaksi / nama..."
                   aria-label="Cari berdasarkan nomor transaksi atau nama">
          </div>
        </div>

        <!-- Submit Button -->
        <div style="display:flex;gap:8px;">
          <button type="submit" class="btn-primary" id="btn-tampilkan-laporan" style="flex:1;" :disabled="loading">
            <i :class="loading ? 'ph ph-spinner-gap spin' : 'ph ph-funnel'" aria-hidden="true"></i>
            <span x-text="loading ? 'Memuat...' : 'Tampilkan Data'"></span>
          </button>
        </div>

      </div>
    </form>
  </div>

  <!-- Summary Cards -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:16px;">

    <!-- Total Transaksi -->
    <div class="panel" style="padding:20px;">
      <div style="font-size:0.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">
        Total Transaksi Terdata
      </div>
      <div class="font-num" style="font-size:1.625rem;font-weight:700;color:var(--text);">
        <span>{{ number_format($rows->count(), 0, ',', '.') }}</span>
        <span style="font-size:0.875rem;font-weight:400;color:var(--muted);">berkas</span>
      </div>
      <div style="font-size:0.75rem;color:var(--muted);margin-top:6px;">
        Periode {{ Fmt::date($dari) }} s/d {{ Fmt::date($sampai) }}
      </div>
    </div>

    <!-- Total Nominal -->
    <div class="panel" style="padding:20px;">
      <div style="font-size:0.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">
        {{ $jenis === 'pembelian' ? 'Total Pengeluaran Bahan' : 'Total Nilai Transaksi' }}
      </div>
      <div class="font-num" style="font-size:1.625rem;font-weight:700;color:var(--accent);">
        {{ Fmt::rupiah($totalNominal) }}
      </div>
      <div style="font-size:0.75rem;color:var(--muted);margin-top:6px;">
        Akumulasi nilai bruto
      </div>
    </div>

    @if($jenis !== 'pembelian')
    <!-- Sisa Piutang -->
    <div class="panel" style="padding:20px;">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;">
        <span style="font-size:0.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;">
          Sisa Piutang Tertunggak
        </span>
        <span class="{{ $totalSisa > 0 ? 'badge-belum' : 'badge-lunas' }}" style="font-size:0.6875rem;font-weight:700;padding:2px 8px;border-radius:6px;">
          {{ $totalSisa > 0 ? 'Tertunggak' : 'Semua Lunas' }}
        </span>
      </div>
      <div class="font-num" style="font-size:1.625rem;font-weight:700;color:{{ $totalSisa > 0 ? 'var(--danger)' : 'var(--success)' }};">
        {{ Fmt::rupiah($totalSisa) }}
      </div>
      <div style="font-size:0.75rem;color:var(--muted);margin-top:6px;">
        Sudah Terbayar: <span class="font-num" style="font-weight:700;color:var(--success);">{{ Fmt::rupiah($totalBayar) }}</span>
      </div>
    </div>
    @endif

  </div>

  <!-- Table Panel -->
  <div class="panel">

    <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
      <div>
        <h2 style="font-size:0.9375rem;font-weight:700;color:var(--text);">
          @if($jenis === 'penjualan')
            Rincian Penjualan Busana
          @elseif($jenis === 'pembelian')
            Rincian Pembelian Bahan Baku
          @else
            Daftar Piutang Pelanggan Belum Lunas
          @endif
        </h2>
        <span style="font-size:0.75rem;color:var(--muted);">
          Ditemukan {{ $rows->count() }} rekaman data pada rentang tanggal terpilih
        </span>
      </div>
    </div>

    @if($rows->isEmpty())
      <!-- Empty State -->
      <div style="padding:56px 24px;text-align:center;">
        <div style="width:52px;height:52px;border-radius:50%;background:var(--tint);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;color:var(--accent);font-size:1.6rem;">
          <i class="ph-duotone ph-file-text" aria-hidden="true"></i>
        </div>
        <p style="font-size:0.9375rem;font-weight:600;color:var(--text);margin-bottom:4px;">
          Tidak ada data transaksi ditemukan
        </p>
        <p style="font-size:0.8125rem;color:var(--muted);max-width:380px;margin:0 auto;">
          Sesuaikan rentang tanggal atau pilih jenis laporan lain di atas untuk menampilkan data.
        </p>
      </div>
    @else
      <div style="overflow-x:auto;">
        <table class="tbl">
          <thead>
            @if($jenis === 'penjualan')
              <tr>
                <th>No. Penjualan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th style="text-align:right;">Total Pesanan</th>
                <th style="text-align:right;">Terbayar</th>
                <th style="text-align:right;">Sisa Piutang</th>
                <th style="text-align:center;">Status</th>
                <th style="text-align:center;">Aksi</th>
              </tr>
            @elseif($jenis === 'pembelian')
              <tr>
                <th>No. Pembelian</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th style="text-align:right;">Total Belanja</th>
                <th style="text-align:center;">Status</th>
                <th style="text-align:center;">Aksi</th>
              </tr>
            @else
              <tr>
                <th>No. Penjualan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>No. Telp</th>
                <th style="text-align:right;">Total Pesanan</th>
                <th style="text-align:right;">Terbayar</th>
                <th style="text-align:right;">Sisa Piutang</th>
                <th style="text-align:center;">Status</th>
                <th style="text-align:center;">Aksi</th>
              </tr>
            @endif
          </thead>
          <tbody>
            @foreach($rows as $row)
              @php
                $rowBadge = match($row->status ?? '') {
                  'LUNAS'      => 'badge-lunas',
                  'DP_LUNAS'   => 'badge-dp',
                  'TERKIRIM'   => 'badge-kirim',
                  default      => 'badge-belum',
                };
              @endphp

              @if($jenis === 'penjualan')
                <tr>
                  <td>
                    <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $row->no_jual }}</span>
                  </td>
                  <td>
                    <span class="font-num" style="color:var(--muted);font-size:0.8125rem;">{{ Fmt::date($row->tgl_jual) }}</span>
                  </td>
                  <td style="font-weight:600;">{{ $row->pelanggan->nama ?? 'Umum' }}</td>
                  <td class="font-num" style="text-align:right;font-weight:600;">{{ Fmt::rupiah($row->total) }}</td>
                  <td class="font-num" style="text-align:right;color:var(--success);font-weight:600;">{{ Fmt::rupiah($row->paid) }}</td>
                  <td class="font-num" style="text-align:right;font-weight:700;color:{{ $row->balance_due > 0 ? 'var(--danger)' : 'var(--success)' }};">
                    {{ Fmt::rupiah($row->balance_due) }}
                  </td>
                  <td style="text-align:center;">
                    <span class="{{ $rowBadge }}" style="display:inline-block;padding:3px 9px;border-radius:6px;font-size:0.72rem;font-weight:700;">
                      {{ $row->status_label }}
                    </span>
                  </td>
                  <td style="text-align:center;">
                    <a href="{{ route('penjualan.show', $row) }}" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;">
                      Lihat
                    </a>
                  </td>
                </tr>
              @elseif($jenis === 'pembelian')
                <tr>
                  <td>
                    <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $row->no_beli }}</span>
                  </td>
                  <td>
                    <span class="font-num" style="color:var(--muted);font-size:0.8125rem;">{{ Fmt::date($row->tgl_beli) }}</span>
                  </td>
                  <td style="font-weight:600;">{{ $row->supplier->nama ?? 'Umum' }}</td>
                  <td class="font-num" style="text-align:right;font-weight:700;">{{ Fmt::rupiah($row->total_beli) }}</td>
                  <td style="text-align:center;">
                    <span class="badge-lunas" style="display:inline-block;padding:3px 9px;border-radius:6px;font-size:0.72rem;font-weight:700;">
                      Tercatat
                    </span>
                  </td>
                  <td style="text-align:center;">
                    <a href="{{ route('pembelian.show', $row) }}" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;">
                      Lihat
                    </a>
                  </td>
                </tr>
              @else
                <tr>
                  <td>
                    <span class="font-num" style="font-weight:700;color:var(--accent);">{{ $row->no_jual }}</span>
                  </td>
                  <td>
                    <span class="font-num" style="color:var(--muted);font-size:0.8125rem;">{{ Fmt::date($row->tgl_jual) }}</span>
                  </td>
                  <td style="font-weight:600;">{{ $row->pelanggan->nama ?? 'Umum' }}</td>
                  <td class="font-num" style="font-size:0.8125rem;color:var(--muted);">{{ $row->pelanggan->tlp ?? '-' }}</td>
                  <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($row->total) }}</td>
                  <!-- DEF-14: Kolom Terbayar menggunakan $row->paid aktual -->
                  <td class="font-num" style="text-align:right;color:var(--success);font-weight:600;">{{ Fmt::rupiah($row->paid) }}</td>
                  <td class="font-num" style="text-align:right;font-weight:700;color:var(--danger);">{{ Fmt::rupiah($row->balance_due) }}</td>
                  <td style="text-align:center;">
                    <span class="{{ $rowBadge }}" style="display:inline-block;padding:3px 9px;border-radius:6px;font-size:0.72rem;font-weight:700;">
                      {{ $row->status_label }}
                    </span>
                  </td>
                  <td style="text-align:center;">
                    <a href="{{ route('penjualan.show', $row) }}" class="btn-outline" style="min-height:34px;padding:4px 10px;font-size:0.75rem;">
                      Kelola
                    </a>
                  </td>
                </tr>
              @endif
            @endforeach
          </tbody>
          <tfoot>
            <tr style="background:var(--tint);font-weight:700;">
              @if($jenis === 'penjualan')
                <td colspan="3" style="padding:12px 16px;">TOTAL KESELURUHAN</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;">{{ Fmt::rupiah($totalNominal) }}</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;color:var(--success);">{{ Fmt::rupiah($totalBayar) }}</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;color:{{ $totalSisa > 0 ? 'var(--danger)' : 'var(--success)' }};">{{ Fmt::rupiah($totalSisa) }}</td>
                <td colspan="2"></td>
              @elseif($jenis === 'pembelian')
                <td colspan="3" style="padding:12px 16px;">TOTAL PEMBELIAN BAHAN</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;">{{ Fmt::rupiah($totalNominal) }}</td>
                <td colspan="2"></td>
              @else
                <td colspan="4" style="padding:12px 16px;">TOTAL PIUTANG AKTIF</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;">{{ Fmt::rupiah($totalNominal) }}</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;color:var(--success);">{{ Fmt::rupiah($totalBayar) }}</td>
                <td class="font-num" style="text-align:right;padding:12px 16px;color:var(--danger);">{{ Fmt::rupiah($totalSisa) }}</td>
                <td colspan="2"></td>
              @endif
            </tr>
          </tfoot>
        </table>
      </div>
    @endif

  </div>

</div>
@endsection
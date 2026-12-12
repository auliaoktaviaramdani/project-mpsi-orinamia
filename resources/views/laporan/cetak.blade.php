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
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Laporan - {{ strtoupper($jenis) }} - PT Cahaya Binar Berlian</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <meta name="theme-color" content="#6E387A">
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 10.5pt;
      color: #24222A;
      background: #FAF9FC;
      padding: 24px;
    }
    .print-sheet {
      max-width: 920px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 1px solid #E4DFEC;
      border-radius: 10px;
      padding: 36px 40px;
    }
    .font-editorial { font-family: 'Newsreader', Georgia, serif; }
    .font-num {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      font-variant-numeric: tabular-nums lining-nums;
      letter-spacing: -0.01em;
      white-space: nowrap;
    }
    .report-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      font-size: 9.2pt;
    }
    .report-table th {
      background: #F4EFFA;
      color: #5E586E;
      font-weight: 700;
      text-transform: uppercase;
      font-size: 7.8pt;
      letter-spacing: 0.05em;
      padding: 9px 10px;
      border-top: 1px solid #E4DFEC;
      border-bottom: 2px solid #6E387A;
      text-align: left;
    }
    .report-table td {
      padding: 8px 10px;
      border-bottom: 1px solid #E4DFEC;
    }
    .report-table tfoot td {
      background: #FAF9FC;
      font-weight: 700;
      border-top: 1.5px solid #6E387A;
      border-bottom: 2px solid #6E387A;
      padding: 10px;
    }
    .btn-print {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      min-height: 40px;
      padding: 8px 18px;
      background: #6E387A;
      color: #FFFFFF;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      text-decoration: none;
    }
    @media print {
      @page { size: A4 portrait; margin: 12mm; }
      body { background: #FFFFFF; padding: 0; }
      .print-sheet { border: none; padding: 0; max-width: 100%; }
      .no-print { display: none !important; }
      .report-table th, .report-table tfoot td { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body>

  <!-- Floating action bar for printing -->
  <div class="no-print" style="max-width:920px;margin:0 auto 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
    <button type="button" onclick="window.close()" style="display:inline-flex;align-items:center;gap:6px;min-height:40px;background:#fff;border:1px solid #D5CEE2;padding:8px 16px;border-radius:8px;cursor:pointer;font-weight:600;font-size:0.85rem;color:#5E586E;">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Tutup Jendela
    </button>
    <button type="button" onclick="window.print()" class="btn-print" id="btn-print-laporan">
      <i class="ph ph-printer" aria-hidden="true"></i>
      Cetak Sekarang (Print)
    </button>
  </div>

  <div class="print-sheet">

    <!-- Header Surat / Dokumen Resmi PT Cahaya Binar Berlian -->
    <div style="display:flex;align-items:flex-start;justify-content:space-between;border-bottom:2px solid #6E387A;padding-bottom:16px;margin-bottom:20px;gap:20px;">
      <div style="display:flex;align-items:flex-start;gap:14px;">
        <div style="width:48px;height:48px;border-radius:50%;background:#fff;border:1px solid #E4DFEC;display:flex;align-items:center;justify-content:center;padding:2px;flex-shrink:0;">
          <svg width="40" height="40" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia">
            <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
            <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
            <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
            <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
          </svg>
        </div>
        <div>
          <div style="font-size:1.05rem;font-weight:800;letter-spacing:0.04em;color:#24222A;">
            PT CAHAYA BINAR BERLIAN
          </div>
          <div style="font-size:0.7rem;letter-spacing:0.2em;color:#6E387A;font-weight:700;">ORINAMIA DAILY WEAR &amp; KONVEKSI</div>
          <div style="font-size:0.72rem;color:#5E586E;margin-top:3px;">
            SK AHU-0202685.AH.01.30. Tahun 2024 &bull; NIB 2104240036065 &bull; Karawaci, Tangerang
          </div>
        </div>
      </div>
      <div style="text-align:right;flex-shrink:0;">
        <div class="font-editorial" style="font-size:1.35rem;font-weight:600;color:#24222A;">
          @if($jenis === 'penjualan')
            Laporan Penjualan Busana
          @elseif($jenis === 'pembelian')
            Laporan Pembelian Bahan
          @else
            Laporan Monitoring Piutang
          @endif
        </div>
        <div style="font-size:0.8rem;color:#5E586E;margin-top:2px;">
          Periode: <strong class="font-num">{{ Fmt::date($dari) }}</strong> s/d <strong class="font-num">{{ Fmt::date($sampai) }}</strong>
        </div>
        @if(!empty($search))
        <div style="font-size:0.75rem;color:#5E586E;margin-top:2px;">Kata kunci: <strong>{{ $search }}</strong></div>
        @endif
        <div style="font-size:0.72rem;color:#5E586E;margin-top:2px;">
          Dicetak: <span class="font-num">{{ Fmt::tgl(now()) }} {{ now()->format('H:i') }} WIB</span>
        </div>
      </div>
    </div>

    <!-- Tabel Data Laporan -->
    <table class="report-table">
      <thead>
        @if($jenis === 'penjualan')
          <tr>
            <th style="width:5%;text-align:center;">No</th>
            <th style="width:17%;">No. Transaksi</th>
            <th style="width:13%;">Tanggal</th>
            <th style="width:23%;">Pelanggan</th>
            <th style="text-align:right;width:14%;">Total Pesanan</th>
            <th style="text-align:right;width:14%;">Terbayar</th>
            <th style="text-align:right;width:14%;">Sisa Piutang</th>
          </tr>
        @elseif($jenis === 'pembelian')
          <tr>
            <th style="width:5%;text-align:center;">No</th>
            <th style="width:22%;">No. Pembelian</th>
            <th style="width:18%;">Tanggal</th>
            <th style="width:30%;">Supplier</th>
            <th style="text-align:right;width:25%;">Total Pengeluaran</th>
          </tr>
        @else
          <tr>
            <th style="width:5%;text-align:center;">No</th>
            <th style="width:16%;">No. Transaksi</th>
            <th style="width:12%;">Tanggal</th>
            <th style="width:20%;">Pelanggan</th>
            <th style="width:13%;">Kontak</th>
            <th style="text-align:right;width:11%;">Total</th>
            <th style="text-align:right;width:11%;">Terbayar</th>
            <th style="text-align:right;width:12%;">Sisa Piutang</th>
          </tr>
        @endif
      </thead>
      <tbody>
        @forelse($rows as $idx => $row)
          @if($jenis === 'penjualan')
            <tr>
              <td style="text-align:center;">{{ $idx + 1 }}</td>
              <td class="font-num" style="font-weight:600;">{{ $row->no_jual }}</td>
              <td class="font-num">{{ Fmt::date($row->tgl_jual) }}</td>
              <td>{{ $row->pelanggan->nama ?? 'Umum' }}</td>
              <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($row->total) }}</td>
              <!-- DEF-14: Kolom Terbayar menggunakan $row->paid aktual -->
              <td class="font-num" style="text-align:right;color:#047857;">{{ Fmt::rupiah($row->paid) }}</td>
              <td class="font-num" style="text-align:right;font-weight:600;color:{{ $row->balance_due > 0 ? '#B91C1C' : '#047857' }};">
                {{ Fmt::rupiah($row->balance_due) }}
              </td>
            </tr>
          @elseif($jenis === 'pembelian')
            <tr>
              <td style="text-align:center;">{{ $idx + 1 }}</td>
              <td class="font-num" style="font-weight:600;">{{ $row->no_beli }}</td>
              <td class="font-num">{{ Fmt::date($row->tgl_beli) }}</td>
              <td>{{ $row->supplier->nama ?? 'Umum' }}</td>
              <td class="font-num" style="text-align:right;font-weight:600;">{{ Fmt::rupiah($row->total_beli) }}</td>
            </tr>
          @else
            <tr>
              <td style="text-align:center;">{{ $idx + 1 }}</td>
              <td class="font-num" style="font-weight:600;">{{ $row->no_jual }}</td>
              <td class="font-num">{{ Fmt::date($row->tgl_jual) }}</td>
              <td>{{ $row->pelanggan->nama ?? 'Umum' }}</td>
              <td class="font-num">{{ $row->pelanggan->tlp ?? '-' }}</td>
              <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($row->total) }}</td>
              <td class="font-num" style="text-align:right;color:#047857;">{{ Fmt::rupiah($row->paid) }}</td>
              <td class="font-num" style="text-align:right;font-weight:700;color:#B91C1C;">
                {{ Fmt::rupiah($row->balance_due) }}
              </td>
            </tr>
          @endif
        @empty
          <tr>
            <td colspan="8" style="text-align:center;padding:24px;color:#5E586E;">
              Tidak ada rekaman transaksi pada periode tanggal ini.
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        @if($jenis === 'penjualan')
          <tr>
            <td colspan="4" style="text-align:left;">TOTAL KESELURUHAN ({{ $rows->count() }} Transaksi)</td>
            <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($totalNominal) }}</td>
            <td class="font-num" style="text-align:right;color:#047857;">{{ Fmt::rupiah($totalBayar) }}</td>
            <td class="font-num" style="text-align:right;color:{{ $totalSisa > 0 ? '#B91C1C' : '#047857' }};">{{ Fmt::rupiah($totalSisa) }}</td>
          </tr>
        @elseif($jenis === 'pembelian')
          <tr>
            <td colspan="4" style="text-align:left;">TOTAL PENGELUARAN ({{ $rows->count() }} Transaksi)</td>
            <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($totalNominal) }}</td>
          </tr>
        @else
          <tr>
            <td colspan="5" style="text-align:left;">TOTAL PIUTANG AKTIF ({{ $rows->count() }} Transaksi)</td>
            <td class="font-num" style="text-align:right;">{{ Fmt::rupiah($totalNominal) }}</td>
            <td class="font-num" style="text-align:right;color:#047857;">{{ Fmt::rupiah($totalBayar) }}</td>
            <td class="font-num" style="text-align:right;color:#B91C1C;">{{ Fmt::rupiah($totalSisa) }}</td>
          </tr>
        @endif
      </tfoot>
    </table>

    <!-- Tanda Tangan Pengesahan (DEF-14: Kota Tangerang) -->
    <div style="display:flex;justify-content:space-between;margin-top:40px;page-break-inside:avoid;">
      <div>
        <div style="font-size:8pt;color:#5E586E;font-weight:700;">Catatan:</div>
        <div style="font-size:8pt;color:#5E586E;max-width:340px;line-height:1.5;margin-top:2px;">
          Dokumen laporan ini dicetak secara otomatis dari Sistem Informasi Manajemen Operasional Orinamia (SIMORIN) dan sah sebagai bahan pertanggungjawaban operasional PT Cahaya Binar Berlian.
        </div>
      </div>
      <div style="text-align:center;min-width:210px;">
        <div style="font-size:8.5pt;color:#5E586E;">Tangerang, {{ Fmt::tgl(now()) }}</div>
        <div style="font-size:8.5pt;font-weight:600;margin-top:2px;">Pemilik / Penanggung Jawab</div>
        <div style="height:56px;"></div>
        <div style="font-weight:700;text-decoration:underline;">( PT Cahaya Binar Berlian )</div>
        <div style="font-size:8pt;color:#5E586E;">Orinamia Daily Wear Atelier</div>
      </div>
    </div>

  </div>

</body>
</html>
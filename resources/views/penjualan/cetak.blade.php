@php
  use App\Support\Fmt;
  $pelanggan = $penjualan->pelanggan;
  $totalQty = $penjualan->details->sum('qty');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lembar Rincian Pesanan Produksi - {{ $penjualan->no_jual }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <meta name="theme-color" content="#6E387A">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Newsreader:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #24222A;
      background: #FAF9FC;
      padding: 24px;
      line-height: 1.5;
    }
    .font-editorial { font-family: 'Newsreader', Georgia, serif; }
    .font-num {
      font-family: 'JetBrains Mono', monospace;
      font-variant-numeric: tabular-nums;
      white-space: nowrap;
    }
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 1px solid #E4DFEC;
      border-radius: 10px;
      padding: 40px 44px;
    }
    .toolbar {
      max-width: 820px;
      margin: 0 auto 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 7px;
      min-height: 40px; padding: 8px 16px;
      border-radius: 8px; font-family: inherit; font-size: 0.85rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
    }
    .btn-primary { background: #6E387A; color: #FFFFFF; border: none; }
    .btn-outline { background: #FFFFFF; color: #24222A; border: 1px solid #D5CEE2; }
    .work-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    .work-table th {
      background: #F4EFFA;
      color: #5E586E;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 10px 12px;
      border-top: 1px solid #D5CEE2;
      border-bottom: 2px solid #6E387A;
      text-align: left;
    }
    .work-table td {
      padding: 11px 12px;
      font-size: 0.875rem;
      border-bottom: 1px solid #E4DFEC;
      vertical-align: middle;
    }
    .qc-box {
      display: inline-block;
      width: 14px;
      height: 14px;
      border: 1.5px solid #5E586E;
      border-radius: 3px;
      vertical-align: middle;
      margin-right: 4px;
    }
    .status-pill {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      border: 1.5px solid #6E387A;
      color: #6E387A;
      background: #F4EFFA;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    @media print {
      @page { size: A4 portrait; margin: 12mm; }
      body { background: #FFFFFF !important; padding: 0 !important; }
      .no-print { display: none !important; }
      .sheet { border: none !important; border-radius: 0 !important; padding: 0 !important; max-width: 100% !important; }
      .work-table th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body>

  <div class="toolbar no-print">
    <a href="{{ route('penjualan.show', $penjualan) }}" class="btn btn-outline">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali ke Detail Pesanan
    </a>
    <button type="button" onclick="window.print()" class="btn btn-primary" id="btn-print-produksi">
      <i class="ph ph-printer" aria-hidden="true"></i>
      Cetak Lembar Produksi (A4)
    </button>
  </div>

  <div class="sheet" id="produksi-print-sheet">
    <!-- Kop Resmi PT Cahaya Binar Berlian -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;border-bottom:2px solid #6E387A;padding-bottom:20px;margin-bottom:22px;">
      <div style="display:flex;align-items:flex-start;gap:14px;">
        <svg width="46" height="46" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia" style="flex-shrink:0;">
          <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
          <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
          <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
          <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
        </svg>
        <div>
          <div style="font-size:1.05rem;font-weight:800;color:#24222A;letter-spacing:0.04em;">PT CAHAYA BINAR BERLIAN</div>
          <div style="font-size:0.75rem;font-weight:700;color:#6E387A;letter-spacing:0.14em;margin-top:1px;">ORINAMIA DAILY WEAR &amp; KONVEKSI ATELIER</div>
          <div style="font-size:0.72rem;color:#5E586E;margin-top:4px;line-height:1.5;">
            SK Kemenkumham: <span class="font-num">AHU-0202685.AH.01.30. Tahun 2024</span> &bull; NIB: <span class="font-num">2104240036065</span><br>
            Workshop: Jl. Cibodas Raya No. 10D &bull; Atelier: Jl. Tongkol Raya No. 20C Perum 1, Karawaci, Tangerang
          </div>
        </div>
      </div>

      <div style="text-align:right;flex-shrink:0;">
        <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#6E387A;">WORK ORDER PRODUKSI</div>
        <h1 class="font-editorial" style="font-size:1.3rem;font-weight:600;color:#24222A;margin-top:2px;">Lembar Rincian Pesanan</h1>
        <div class="font-num" style="font-size:1rem;font-weight:700;color:#24222A;margin-top:4px;">{{ $penjualan->no_jual }}</div>
        <div style="margin-top:6px;">
          <span class="status-pill">{{ $penjualan->status_label }}</span>
        </div>
      </div>
    </div>

    <!-- Metadata Pesanan & Pelanggan -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px;padding:14px 16px;border-radius:8px;background:#FAF9FC;border:1px solid #E4DFEC;">
      <div>
        <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#5E586E;margin-bottom:4px;">Informasi Pemesan</div>
        <div style="font-weight:700;font-size:0.95rem;">{{ $pelanggan->nama }}</div>
        <div class="font-num" style="font-size:0.78rem;color:#5E586E;margin-top:2px;">Kode: {{ $pelanggan->no_pelanggan }} &bull; Telp: {{ $pelanggan->tlp ?: '-' }}</div>
        @if($pelanggan->alamat)
        <div style="font-size:0.78rem;color:#5E586E;margin-top:2px;">{{ $pelanggan->alamat }}</div>
        @endif
      </div>
      <div>
        <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#5E586E;margin-bottom:4px;">Jadwal &amp; Penanggung Jawab</div>
        <div style="font-size:0.82rem;">Tanggal Pesanan: <strong class="font-num">{{ Fmt::tgl($penjualan->tgl_jual) }}</strong></div>
        <div style="font-size:0.82rem;margin-top:2px;">Total Kuantitas: <strong class="font-num">{{ number_format($totalQty, 0, ',', '.') }} pcs</strong> ({{ $penjualan->details->count() }} baris spesifikasi)</div>
        <div style="font-size:0.82rem;margin-top:2px;">Admin Pencatat: <strong>{{ $penjualan->user->name }}</strong></div>
        @if($penjualan->invoicePelunasan)
        <div style="font-size:0.82rem;margin-top:2px;">Target Jatuh Tempo Pelunasan: <strong class="font-num">{{ Fmt::tgl($penjualan->invoicePelunasan->jatuh_tempo) }}</strong></div>
        @endif
      </div>
    </div>

    <!-- Tabel Rincian Potong & Jahit -->
    <div style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#5E586E;">
      Daftar Spesifikasi Potong &amp; Jahit (Make-to-Order)
    </div>
    <table class="work-table">
      <thead>
        <tr>
          <th style="width:6%;text-align:center;">No</th>
          <th style="width:36%;">Nama Item / Spesifikasi Busana</th>
          <th style="width:14%;text-align:center;">Ukuran</th>
          <th style="width:12%;text-align:right;">Qty</th>
          <th style="width:32%;text-align:center;">Checklist Tahap Produksi &amp; QC</th>
        </tr>
      </thead>
      <tbody>
        @foreach($penjualan->details as $idx => $d)
        <tr>
          <td class="font-num" style="text-align:center;color:#5E586E;">{{ $idx + 1 }}</td>
          <td style="font-weight:700;">{{ $d->nama_item }}</td>
          <td class="font-num" style="text-align:center;font-weight:600;">{{ $d->ukuran ?: 'Standar' }}</td>
          <td class="font-num" style="text-align:right;font-weight:700;">{{ number_format($d->qty, 0, ',', '.') }} pcs</td>
          <td style="font-size:0.75rem;color:#5E586E;text-align:center;white-space:nowrap;">
            <span class="qc-box"></span>Potong &nbsp;
            <span class="qc-box"></span>Jahit &nbsp;
            <span class="qc-box"></span>QC &nbsp;
            <span class="qc-box"></span>Packing
          </td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr style="background:#FAF9FC;font-weight:700;">
          <td colspan="3" style="text-align:right;padding:10px 12px;border-top:2px solid #6E387A;">TOTAL KUANTITAS PRODUKSI</td>
          <td class="font-num" style="text-align:right;padding:10px 12px;border-top:2px solid #6E387A;color:#6E387A;">{{ number_format($totalQty, 0, ',', '.') }} pcs</td>
          <td style="border-top:2px solid #6E387A;text-align:center;font-size:0.75rem;color:#5E586E;">Zero Defect Target</td>
        </tr>
      </tfoot>
    </table>

    <!-- Standar Mutu Atelier -->
    <div style="padding:14px 16px;border-radius:8px;border:1px dashed #B9A9CF;background:#FAF9FC;margin-bottom:26px;">
      <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6E387A;margin-bottom:6px;">
        Standar Mutu Wajib Atelier PT Cahaya Binar Berlian
      </div>
      <ul style="padding-left:18px;font-size:0.78rem;color:#4A4557;display:grid;grid-template-columns:1fr 1fr;gap:4px 16px;">
        <li>Kerapatan jahitan: 12 sampai 14 SPI (ISO 4915).</li>
        <li>Pengunci sudut saku: Double Bar-Tack 42 tusukan.</li>
        <li>Toleransi ukuran pola maksimal +/- 0,5 cm.</li>
        <li>Pembersihan sisa benang dan steam press wajib sebelum packing.</li>
      </ul>
    </div>

    <!-- Catatan Lapangan -->
    <div style="margin-bottom:28px;">
      <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#5E586E;margin-bottom:6px;">
        Catatan Khusus Potong / Bordir / Pengiriman:
      </div>
      <div style="height:56px;border:1px solid #D5CEE2;border-radius:6px;"></div>
    </div>

    <!-- Kolom Pengesahan & Paraf Tim Produksi -->
    <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:16px;text-align:center;page-break-inside:avoid;">
      <div>
        <div style="font-size:0.75rem;color:#5E586E;">Admin Operasional</div>
        <div style="height:56px;"></div>
        <div style="border-top:1px solid #24222A;padding-top:6px;font-size:0.8rem;font-weight:700;">{{ $penjualan->user->name }}</div>
        <div style="font-size:0.7rem;color:#5E586E;">Penerbit Work Order</div>
      </div>
      <div>
        <div style="font-size:0.75rem;color:#5E586E;">Kepala Potong &amp; Jahit</div>
        <div style="height:56px;"></div>
        <div style="border-top:1px solid #24222A;padding-top:6px;font-size:0.8rem;font-weight:700;">( ................................ )</div>
        <div style="font-size:0.7rem;color:#5E586E;">Workshop Karawaci</div>
      </div>
      <div>
        <div style="font-size:0.75rem;color:#5E586E;">Tangerang, {{ Fmt::tgl(now()) }}</div>
        <div style="height:56px;"></div>
        <div style="border-top:1px solid #24222A;padding-top:6px;font-size:0.8rem;font-weight:700;">( ................................ )</div>
        <div style="font-size:0.7rem;color:#5E586E;">Quality Control &amp; Packing</div>
      </div>
    </div>
  </div>

</body>
</html>

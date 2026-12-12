@php use App\Support\Fmt; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Pembelian - {{ $pembelian->no_beli }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <meta name="theme-color" content="#6E387A">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; color:#24222A; background:#FAF9FC; padding:24px; }
    .font-num { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-variant-numeric: tabular-nums lining-nums; letter-spacing: -0.01em; white-space: nowrap; }
    .sheet { max-width: 760px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E4DFEC; border-radius: 10px; padding: 36px 40px; }
    table { width:100%; border-collapse: collapse; }
    th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #E4DFEC; font-size: 0.875rem; }
    th { background:#F4EFFA; font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#5E586E; border-bottom: 2px solid #6E387A; }
    @media print {
      @page { size: A4 portrait; margin: 12mm; }
      .no-print { display: none !important; }
      body { background: #fff !important; padding: 0 !important; }
      .sheet { border: none !important; padding: 0 !important; max-width: 100% !important; }
      th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body>

<div class="no-print" style="max-width:760px;margin:0 auto 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
  <a href="{{ route('pembelian.show', $pembelian) }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#fff;border:1px solid #D5CEE2;border-radius:8px;color:#24222A;text-decoration:none;font-weight:600;font-size:0.85rem;">
    <i class="ph ph-arrow-left" aria-hidden="true"></i> Kembali
  </a>
  <button type="button" onclick="window.print()" style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:#6E387A;color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:700;font-size:0.85rem;">
    <i class="ph ph-printer" aria-hidden="true"></i> Cetak Dokumen
  </button>
</div>

<div class="sheet">
  <!-- Header -->
  <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #6E387A;padding-bottom:20px;margin-bottom:22px;gap:20px;">
    <div>
      <div style="font-size:1.05rem;font-weight:800;letter-spacing:0.04em;color:#24222A;">PT CAHAYA BINAR BERLIAN</div>
      <div style="font-size:0.7rem;letter-spacing:0.18em;color:#6E387A;font-weight:700;margin-top:2px;">ORINAMIA DAILY WEAR &amp; KONVEKSI</div>
      <p style="font-size:0.75rem;color:#5E586E;margin-top:6px;line-height:1.55;">
        SK Kemenkumham: <span class="font-num">AHU-0202685.AH.01.30. Tahun 2024</span> &bull; NIB: <span class="font-num">2104240036065</span><br>
        Jl. Tongkol Raya No. 20C Perum 1, Karawaci, Tangerang &bull; WA: 0857 1610 7394
      </p>
    </div>
    <div style="text-align:right;flex-shrink:0;">
      <div style="font-weight:800;font-size:0.95rem;text-transform:uppercase;letter-spacing:0.08em;color:#6E387A;">BUKTI PEMBELIAN BAHAN</div>
      <div class="font-num" style="font-weight:700;font-size:0.95rem;margin-top:6px;">{{ $pembelian->no_beli }}</div>
      <div style="font-size:0.8rem;color:#5E586E;margin-top:2px;">Tgl. Beli: {{ Fmt::tgl($pembelian->tgl_beli) }}</div>
      @if($pembelian->no_faktur)
      <div class="font-num" style="font-size:0.8rem;color:#5E586E;">Faktur: {{ $pembelian->no_faktur }}</div>
      @endif
    </div>
  </div>

  <!-- Supplier -->
  <div style="margin-bottom:20px;padding:12px 14px;background:#FAF9FC;border:1px solid #E4DFEC;border-radius:8px;">
    <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;color:#5E586E;margin-bottom:4px;">Supplier Pemasok</div>
    <div style="font-weight:700;font-size:0.95rem;">{{ $pembelian->supplier->nama }}</div>
    @if($pembelian->supplier->alamat)<div style="font-size:0.82rem;color:#5E586E;margin-top:2px;">{{ $pembelian->supplier->alamat }}</div>@endif
    @if($pembelian->supplier->tlp)<div class="font-num" style="font-size:0.8rem;color:#5E586E;margin-top:2px;">{{ $pembelian->supplier->tlp }}</div>@endif
  </div>

  <!-- Items -->
  <table style="margin-bottom:24px;">
    <thead>
      <tr>
        <th>Bahan Baku</th>
        <th style="text-align:right;">Qty</th>
        <th style="text-align:right;">Harga / Satuan</th>
        <th style="text-align:right;">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($pembelian->details as $d)
      <tr>
        <td><strong>{{ $d->bahan->nama_bahan }}</strong> <span style="color:#5E586E;">({{ $d->bahan->satuan }})</span></td>
        <td class="font-num" style="text-align:right;">{{ number_format($d->qty, 2, ',', '.') }}</td>
        <td class="font-num" style="text-align:right;">{{ Fmt::rp($d->harga_satuan_saat_transaksi) }}</td>
        <td class="font-num" style="text-align:right;font-weight:700;">{{ Fmt::rp($d->subtotal) }}</td>
      </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr style="border-top:2px solid #6E387A;background:#FAF9FC;">
        <td colspan="3" style="font-weight:700;text-align:right;">TOTAL PEMBELIAN</td>
        <td class="font-num" style="font-weight:800;text-align:right;color:#6E387A;">{{ Fmt::rp($pembelian->total_beli) }}</td>
      </tr>
    </tfoot>
  </table>

  <!-- Footer -->
  <div style="display:flex;justify-content:flex-end;margin-top:32px;page-break-inside:avoid;">
    <div style="text-align:center;min-width:200px;">
      <div style="font-size:0.8rem;color:#5E586E;margin-bottom:54px;">Tangerang, {{ Fmt::tgl(now()) }}</div>
      <div style="border-top:1.5px solid #24222A;padding-top:6px;">
        <div style="font-weight:700;">{{ $pembelian->user->name }}</div>
        <div style="font-size:0.75rem;color:#5E586E;">PT Cahaya Binar Berlian</div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

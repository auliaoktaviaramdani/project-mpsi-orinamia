@extends('layouts.simorin')
@section('title', 'Cetak Invoice - ' . $invoice->nomor)

@php
  use App\Support\Fmt;
  $penjualan = $invoice->penjualan;
  $pelanggan = $penjualan->pelanggan;
  $isDP      = $invoice->jenis === 'DP';
  $isLunas   = $invoice->status === 'LUNAS';
@endphp

@section('content')

<div class="no-print" style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
  <a href="{{ route('penjualan.show', $penjualan) }}" class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.8rem;">
    <i class="ph ph-arrow-left" aria-hidden="true"></i>
    Kembali
  </a>
  <h1 class="font-editorial" style="font-size:1.5rem;font-weight:600;flex:1;">
    Cetak {{ $isDP ? 'Invoice DP' : 'Invoice Pelunasan' }}
  </h1>
  <button type="button" onclick="window.print()" class="btn-primary" id="btn-cetak">
    <i class="ph ph-printer" style="font-size:1.05rem;" aria-hidden="true"></i>
    Cetak Dokumen
  </button>
</div>

<!-- Lembar A4 (DEF-11: Kop Resmi PT Cahaya Binar Berlian + AHU/NIB + Stempel LUNAS/BELUM LUNAS) -->
<div id="invoice-print" style="max-width:820px;margin:0 auto;background:#FFFFFF;border:1px solid #E4DFEC;border-radius:10px;padding:44px 48px;color:#24222A;position:relative;">

  <!-- Header Invoice & Kop Resmi PT -->
  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:24px;border-bottom:2px solid #6E387A;padding-bottom:24px;margin-bottom:24px;">

    <!-- Logo, Badan Hukum, & Legalitas Resmi -->
    <div style="max-width:440px;">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
        <svg width="48" height="48" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia" style="flex-shrink:0;">
          <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
          <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
          <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
          <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
        </svg>
        <div>
          <div style="font-size:1.1rem;font-weight:800;letter-spacing:0.04em;color:#24222A;">
            PT CAHAYA BINAR BERLIAN
          </div>
          <div style="font-size:0.72rem;font-weight:700;letter-spacing:0.18em;color:#6E387A;margin-top:1px;">
            ORINAMIA DAILY WEAR &amp; KONVEKSI
          </div>
        </div>
      </div>

      <div style="font-size:0.76rem;color:#4B4659;line-height:1.6;">
        <div><strong>SK Kemenkumham RI:</strong> <span class="font-num">AHU-0202685.AH.01.30. Tahun 2024</span></div>
        <div><strong>Nomor Induk Berusaha (NIB):</strong> <span class="font-num">2104240036065</span></div>
        <div style="margin-top:4px;color:#5E586E;">
          Atelier: Jl. Tongkol Raya No. 20C Perum 1, Karawaci, Tangerang<br>
          Workshop: Jl. Cibodas Raya No. 10D Perum 1, Karawaci, Tangerang &bull; WA: <span class="font-num">0857 1610 7394</span>
        </div>
      </div>
    </div>

    <!-- Judul, Nomor Invoice & Stempel Status Dinamis -->
    <div style="text-align:right;flex-shrink:0;">
      <span class="print-exact" style="display:inline-block;padding:6px 18px;border-radius:6px;background:#6E387A;color:#FFFFFF;font-size:0.85rem;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;">
        {{ $isDP ? 'INVOICE DP' : 'INVOICE PELUNASAN' }}
      </span>
      <p class="font-num" style="font-size:1.05rem;font-weight:700;margin-top:10px;color:#24222A;">
        {{ $invoice->nomor }}
      </p>
      <p style="font-size:0.78rem;color:#5E586E;margin-top:4px;">
        Tgl. Terbit: <span class="font-num">{{ Fmt::tgl(now()) }}</span>
      </p>
      <p style="font-size:0.78rem;color:#5E586E;margin-top:2px;">
        Jatuh Tempo: <span class="font-num" style="font-weight:700;color:{{ now()->gt($invoice->jatuh_tempo) && ! $isLunas ? '#991B1B' : '#24222A' }}">
          {{ Fmt::tgl($invoice->jatuh_tempo) }}
        </span>
      </p>

      <!-- Stempel / Badge Status Pembayaran Dinamis (FR-INV-01 / DEF-11) -->
      <div style="margin-top:12px;">
        @if($isLunas)
        <span id="invoice-status-stamp" class="print-exact" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:6px;border:2px solid #047857;background:#ECFDF5;color:#065F46;font-size:0.85rem;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;">
          LUNAS
        </span>
        @else
        <span id="invoice-status-stamp" class="print-exact" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:6px;border:2px solid #B91C1C;background:#FEF2F2;color:#991B1B;font-size:0.85rem;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;">
          BELUM LUNAS
        </span>
        @endif
      </div>
    </div>
  </div>

  <!-- Info Tagihan -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:26px;">
    <div>
      <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#5E586E;margin-bottom:6px;">Ditagihkan Kepada</div>
      <div style="font-weight:700;font-size:1rem;color:#24222A;">{{ $pelanggan->nama }}</div>
      <div class="font-num" style="font-size:0.8rem;color:#5E586E;margin-top:2px;">{{ $pelanggan->no_pelanggan }}</div>
      @if($pelanggan->alamat)
      <div style="font-size:0.82rem;color:#5E586E;margin-top:4px;">{{ $pelanggan->alamat }}</div>
      @endif
      @if($pelanggan->tlp)
      <div class="font-num" style="font-size:0.8rem;color:#5E586E;margin-top:2px;">{{ $pelanggan->tlp }}</div>
      @endif
    </div>
    <div>
      <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#5E586E;margin-bottom:6px;">Referensi Pesanan</div>
      <div class="font-num" style="font-weight:700;color:#24222A;">{{ $penjualan->no_jual }}</div>
      <div style="font-size:0.82rem;color:#5E586E;margin-top:2px;">Tgl. Pesanan: {{ Fmt::tgl($penjualan->tgl_jual) }}</div>
      <div style="font-size:0.82rem;color:#5E586E;margin-top:2px;">Status Pesanan: <strong>{{ $penjualan->status_label }}</strong></div>
    </div>
  </div>

  <!-- Tabel Item -->
  <table style="width:100%;border-collapse:collapse;margin-bottom:24px;">
    <thead>
      <tr class="print-exact" style="background:#FAF9FC;border-top:1px solid #E4DFEC;border-bottom:2px solid #6E387A;">
        <th style="padding:10px 12px;text-align:left;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#5E586E;">Nama Item</th>
        <th style="padding:10px 8px;text-align:center;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#5E586E;">Ukuran</th>
        <th style="padding:10px 8px;text-align:right;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#5E586E;">Qty</th>
        <th style="padding:10px 12px;text-align:right;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#5E586E;">Harga Satuan</th>
        <th style="padding:10px 12px;text-align:right;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#5E586E;">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($penjualan->details as $d)
      <tr style="border-bottom:1px solid #ECE7F2;">
        <td style="padding:10px 12px;font-size:0.875rem;font-weight:600;color:#24222A;">{{ $d->nama_item }}</td>
        <td style="padding:10px 8px;text-align:center;font-size:0.85rem;color:#5E586E;">{{ $d->ukuran ?: '-' }}</td>
        <td class="font-num" style="padding:10px 8px;text-align:right;font-size:0.85rem;color:#24222A;">{{ number_format($d->qty, 0, ',', '.') }}</td>
        <td class="font-num" style="padding:10px 12px;text-align:right;font-size:0.85rem;color:#24222A;">{{ Fmt::rp($d->harga_satuan) }}</td>
        <td class="font-num" style="padding:10px 12px;text-align:right;font-size:0.85rem;font-weight:600;color:#24222A;">{{ Fmt::rp($d->subtotal) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- Ringkasan & Stempel Besar -->
  <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:28px;flex-wrap:wrap;">
    <div>
      @if($isLunas)
      <div class="print-exact" style="display:inline-block;padding:10px 22px;border:3px double #047857;border-radius:8px;color:#065F46;background:#ECFDF5;transform:rotate(-4deg);">
        <div style="font-size:1.15rem;font-weight:800;letter-spacing:0.18em;">LUNAS</div>
        <div class="font-num" style="font-size:0.68rem;font-weight:600;margin-top:2px;">
          Terverifikasi PT Cahaya Binar Berlian
        </div>
      </div>
      @else
      <div class="print-exact" style="display:inline-block;padding:10px 22px;border:3px double #B91C1C;border-radius:8px;color:#991B1B;background:#FEF2F2;transform:rotate(-4deg);">
        <div style="font-size:1.15rem;font-weight:800;letter-spacing:0.14em;">BELUM LUNAS</div>
        <div class="font-num" style="font-size:0.68rem;font-weight:600;margin-top:2px;">
          Jatuh Tempo: {{ Fmt::tglPendek($invoice->jatuh_tempo) }}
        </div>
      </div>
      @endif
    </div>

    <div style="min-width:320px;">
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #E4DFEC;font-size:0.875rem;">
        <span style="color:#5E586E;">Total Nilai Pesanan</span>
        <span class="font-num" style="font-weight:600;color:#24222A;">{{ Fmt::rp($penjualan->total) }}</span>
      </div>
      @if($isDP)
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #E4DFEC;font-size:0.875rem;">
        <span style="color:#5E586E;">Invoice Pelunasan (ditangguhkan)</span>
        <span class="font-num" style="color:#5E586E;">{{ Fmt::rp($penjualan->total - $invoice->jumlah) }}</span>
      </div>
      @endif
      <div style="display:flex;justify-content:space-between;padding:12px 0;font-size:1rem;font-weight:700;border-top:2px solid #6E387A;margin-top:4px;">
        <span>{{ $isDP ? 'Tagihan Termin I (DP)' : 'Tagihan Termin II (Pelunasan)' }}</span>
        <span class="font-num" style="color:#6E387A;">{{ Fmt::rp($invoice->jumlah) }}</span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.875rem;">
        <span style="color:#5E586E;">Sudah Dibayar</span>
        <span class="font-num" style="color:#047857;font-weight:600;">{{ Fmt::rp($invoice->totalPaid()) }}</span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.9rem;font-weight:700;">
        <span>Sisa Tagihan (Balance Due)</span>
        <span class="font-num" style="color:{{ $invoice->sisaTagihan() > 0 ? '#991B1B' : '#047857' }};">
          {{ Fmt::rp($invoice->sisaTagihan()) }}
        </span>
      </div>
    </div>
  </div>

  <!-- Info Pembayaran Resmi -->
  <div class="print-exact" style="background:#FAF9FC;border:1px solid #E4DFEC;border-radius:8px;padding:16px 20px;margin-bottom:28px;">
    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#5E586E;margin-bottom:6px;">Rekening Pembayaran Resmi Perusahaan:</div>
    <div style="font-size:0.9rem;font-weight:700;color:#24222A;">Bank Syariah Indonesia (BSI)</div>
    <div class="font-num" style="font-size:1.15rem;font-weight:700;letter-spacing:0.06em;margin-top:4px;color:#6E387A;">7273909413</div>
    <div style="font-size:0.82rem;color:#5E586E;margin-top:2px;">a/n PT Cahaya Binar Berlian</div>
  </div>

  <!-- Tanda Tangan -->
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-top:16px;page-break-inside:avoid;">
    <div style="font-size:0.75rem;color:#5E586E;max-width:340px;line-height:1.5;">
      Dokumen komersial resmi diterbitkan oleh <strong>PT Cahaya Binar Berlian</strong> melalui sistem SIMORIN. Harap cantumkan nomor invoice saat melakukan transfer pembayaran.
    </div>
    <div style="text-align:center;min-width:210px;">
      <div style="font-size:0.8rem;color:#5E586E;margin-bottom:58px;">
        Tangerang, {{ Fmt::tgl(now()) }}
      </div>
      <div style="border-top:1.5px solid #24222A;padding-top:6px;">
        <div style="font-weight:700;font-size:0.875rem;color:#24222A;">{{ $penjualan->user->name }}</div>
        <div style="font-size:0.75rem;color:#5E586E;">PT Cahaya Binar Berlian</div>
      </div>
    </div>
  </div>

</div>

<style>
  .print-exact {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }
  @media print {
    @page { size: A4 portrait; margin: 12mm; }
    .no-print { display: none !important; }
    body { background: white !important; padding: 0 !important; }
    #invoice-print {
      border: none !important;
      border-radius: 0 !important;
      padding: 0 !important;
      max-width: 100% !important;
      box-shadow: none !important;
    }
  }
</style>
@endsection

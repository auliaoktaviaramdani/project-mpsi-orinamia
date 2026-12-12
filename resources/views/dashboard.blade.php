@extends('layouts.simorin')
@section('title', 'Dashboard')

@section('content')
<div style="display:flex;flex-direction:column;gap:22px;">

  <!-- Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.8rem;font-weight:600;color:var(--text);">Ringkasan Operasional</h1>
      <p style="font-size:0.8375rem;color:var(--muted);margin-top:4px;">
        PT Cahaya Binar Berlian (Orinamia Daily Wear) &bull; {{ \App\Support\Fmt::tgl(now()) }}
      </p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn-outline" style="font-size:0.8125rem;">
      <i class="ph ph-globe" aria-hidden="true"></i>
      Lihat Web Profil PT
      <i class="ph ph-arrow-up-right" style="font-size:0.9rem;" aria-hidden="true"></i>
    </a>
  </div>

  <!-- Bento Grid KPI Section (ENERGY 1 / RHYTHM 2 / MOTION 1) -->
  <section style="display:grid;grid-template-columns:repeat(12, 1fr);gap:16px;" aria-label="Ringkasan Keuangan">

    <!-- Focal Card: Piutang Aktif -->
    <div class="panel" style="grid-column:span 12;padding:24px;" id="card-piutang">
      <div style="display:grid;grid-template-columns:1fr auto;gap:16px;align-items:start;">
        <div>
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
            <span style="font-size:0.72rem;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:0.06em;">
              Fokus Piutang Usaha
            </span>
            @if($invoiceMenunggu > 0)
            <span class="badge-belum" style="padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
              <i class="ph ph-clock" aria-hidden="true"></i>
              <span class="font-num">{{ $invoiceMenunggu }}</span> Invoice Menunggu
            </span>
            @else
            <span class="badge-lunas" style="padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
              <i class="ph ph-check-circle" aria-hidden="true"></i>
              Semua Tagihan Lunas
            </span>
            @endif
          </div>

          <h2 class="font-editorial" style="font-size:1.3rem;font-weight:600;color:var(--text);margin-bottom:14px;">
            Tagihan Pelanggan Belum Lunas
          </h2>

          <div style="display:flex;align-items:baseline;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
            <span style="font-size:0.9rem;font-weight:600;color:var(--muted);">Rp</span>
            <span class="font-num anim-kpi-counter" data-val="{{ (int) $totalPiutang }}"
                  style="font-size:clamp(1.8rem, 3.5vw, 2.5rem);font-weight:700;letter-spacing:-0.02em;color:var(--text);">
              {{ number_format($totalPiutang, 0, ',', '.') }}
            </span>
            <span style="font-size:0.8125rem;color:var(--muted);margin-left:4px;">
              dari total pesanan <span class="font-num" style="color:var(--text);font-weight:600;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</span>
            </span>
          </div>

          <!-- Progress Bar Rasio Penerimaan Kas -->
          <div>
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;font-size:0.78rem;margin-bottom:8px;">
              <span style="color:var(--muted);">
                Sudah Diterima:
                <strong class="font-num" style="color:var(--success);">
                  Rp {{ number_format($totalPaid, 0, ',', '.') }} ({{ $paidPercent }}%)
                </strong>
              </span>
              <span style="color:var(--muted);">
                Sisa Piutang:
                <strong class="font-num" style="color:{{ $totalPiutang > 0 ? 'var(--danger)' : 'var(--success)' }};">
                  Rp {{ number_format($totalPiutang, 0, ',', '.') }} ({{ $unpaidPercent }}%)
                </strong>
              </span>
            </div>
            <div style="width:100%;height:10px;border-radius:99px;background:var(--tint);overflow:hidden;display:flex;border:1px solid var(--border);">
              <div id="kpi-progress-fill" style="height:100%;background:var(--accent);width:{{ $paidPercent }}%;transform-origin:left center;"></div>
            </div>
          </div>
        </div>

        <div class="desktop-only" style="display:flex;align-items:center;justify-content:center;width:64px;height:64px;border-radius:12px;background:var(--tint);border:1px solid var(--border);color:var(--accent);font-size:1.85rem;flex-shrink:0;">
          <i class="ph-duotone ph-wallet" aria-hidden="true"></i>
        </div>
      </div>
    </div>

    <!-- Split Bento: Ringkasan Penjualan & Pengadaan -->
    <div class="panel" style="grid-column:span 12;overflow:hidden;" id="card-penjualan">
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));">

        <!-- Penjualan -->
        <div style="padding:22px 24px;border-right:1px solid var(--border);border-bottom:1px solid var(--border);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
            <span style="font-size:0.72rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Total Penjualan</span>
            <i class="ph-duotone ph-receipt" style="font-size:1.35rem;color:var(--accent);" aria-hidden="true"></i>
          </div>
          <h3 class="font-editorial" style="font-size:1.15rem;font-weight:600;margin-bottom:12px;">Pesanan Pelanggan</h3>
          <div style="margin-bottom:14px;">
            <span style="font-size:0.875rem;font-weight:600;color:var(--muted);">Rp </span>
            <span class="font-num anim-kpi-counter" data-val="{{ (int) $totalPenjualan }}" style="font-size:1.75rem;font-weight:700;color:var(--text);">
              {{ number_format($totalPenjualan, 0, ',', '.') }}
            </span>
          </div>
          <div style="border-top:1px dashed var(--border);padding-top:12px;display:flex;justify-content:space-between;font-size:0.76rem;color:var(--muted);">
            <span><strong class="font-num" style="color:var(--text);">{{ $jumlahPesanan }}</strong> Pesanan Tercatat</span>
            <span>Skema 2 Termin Invoice</span>
          </div>
        </div>

        @can('owner')
        <!-- Pembelian (Khusus Owner / Pimpinan) -->
        <div style="padding:22px 24px;border-bottom:1px solid var(--border);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
            <span style="font-size:0.72rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Pembelian Bahan Baku</span>
            <i class="ph-duotone ph-shopping-bag" style="font-size:1.35rem;color:var(--accent);" aria-hidden="true"></i>
          </div>
          <h3 class="font-editorial" style="font-size:1.15rem;font-weight:600;margin-bottom:12px;">Belanja Kain &amp; Aksesoris</h3>
          <div style="margin-bottom:14px;">
            <span style="font-size:0.875rem;font-weight:600;color:var(--muted);">Rp </span>
            <span class="font-num anim-kpi-counter" data-val="{{ (int) $totalPembelian }}" style="font-size:1.75rem;font-weight:700;color:var(--text);">
              {{ number_format($totalPembelian, 0, ',', '.') }}
            </span>
          </div>
          <div style="border-top:1px dashed var(--border);padding-top:12px;display:flex;justify-content:space-between;font-size:0.76rem;color:var(--muted);">
            <span><strong class="font-num" style="color:var(--text);">{{ $jumlahFaktur }}</strong> Faktur Supplier</span>
            <span>Pengadaan Bahan Baku</span>
          </div>
        </div>
        @endcan

      </div>
    </div>

  </section>

  <!-- Quick Links -->
  <section aria-label="Akses Cepat">
    <h2 class="font-editorial" style="font-size:1.15rem;font-weight:600;margin-bottom:12px;color:var(--text);">Akses Cepat Operasional</h2>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
      <a href="{{ route('penjualan.index') }}" class="btn-outline">
        <i class="ph ph-receipt" aria-hidden="true"></i>
        Meja Kerja Penjualan
      </a>
      @can('admin')
      <a href="{{ route('penjualan.create') }}" class="btn-primary">
        <i class="ph ph-plus-circle" aria-hidden="true"></i>
        Catat Pesanan Baru
      </a>
      <a href="{{ route('master.pelanggan.index') }}" class="btn-outline">
        <i class="ph ph-address-book" aria-hidden="true"></i>
        Data Pelanggan
      </a>
      @endcan
      @can('owner')
      <a href="{{ route('pembelian.create') }}" class="btn-primary">
        <i class="ph ph-shopping-bag" aria-hidden="true"></i>
        Catat Pembelian Bahan
      </a>
      <a href="{{ route('master.bahan.index') }}" class="btn-outline">
        <i class="ph ph-swatches" aria-hidden="true"></i>
        Katalog Bahan Baku
      </a>
      @endcan
      <a href="{{ route('laporan.index') }}" class="btn-outline">
        <i class="ph ph-chart-line-up" aria-hidden="true"></i>
        Laporan Keuangan
      </a>
    </div>
  </section>

</div>
@endsection

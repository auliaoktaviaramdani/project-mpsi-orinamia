@extends('layouts.simorin')
@section('title', 'Data Master Pelanggan')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '', openDelete(u, n) { this.deleteUrl = u; this.deleteName = n; this.deleteModal = true; } }">
  @include('master._tabs')

  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.75rem;font-weight:600;">Data Master Pelanggan</h1>
    </div>
    <a href="{{ route('master.pelanggan.create') }}" class="btn-primary" id="btn-pelanggan-baru">
      <i class="ph ph-plus-circle" style="font-size:1.05rem;" aria-hidden="true"></i>
      Tambah Pelanggan
    </a>
  </div>
  <!-- Form Pencarian Pelanggan (?q=) -->
  <form action="{{ route('master.pelanggan.index') }}" method="GET" role="search"
        style="display:flex;align-items:center;gap:8px;max-width:380px;margin-bottom:16px;">
    <div style="position:relative;flex:1;">
      <i class="ph ph-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none;" aria-hidden="true"></i>
      <input type="search" name="q" value="{{ request('q') }}"
             class="form-input" style="min-height:40px;padding-left:36px;font-size:0.8125rem;"
             placeholder="Cari kode atau nama pelanggan..." aria-label="Cari pelanggan">
    </div>
    <button type="submit" class="btn-outline" style="min-height:40px;padding:6px 14px;font-size:0.8rem;">Cari</button>
    @if(request('q'))
    <a href="{{ route('master.pelanggan.index') }}" class="btn-outline" style="min-height:40px;padding:6px 10px;" aria-label="Reset pencarian">
      <i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i>
    </a>
    @endif
  </form>

  @if($pelanggans->isEmpty())
  <div class="panel" style="padding:64px 24px;text-align:center;">
    <i class="ph-duotone ph-buildings" style="font-size:2.75rem;color:var(--muted);display:block;margin-bottom:12px;" aria-hidden="true"></i>
    <p class="font-editorial" style="font-size:1.375rem;font-weight:600;margin-bottom:8px;">{{ request('q') ? 'Pelanggan Tidak Ditemukan' : 'Belum Ada Pelanggan' }}</p>
    <p style="font-size:0.8375rem;color:var(--muted);margin-bottom:16px;">Tambahkan pelanggan instansi atau perorangan untuk mulai mencatat pesanan.</p>
    <a href="{{ route('master.pelanggan.create') }}" class="btn-primary">
      <i class="ph ph-plus" aria-hidden="true"></i> Tambah Pelanggan
    </a>
  </div>
  @else
  <div class="panel" style="overflow-x:auto;">
    <table class="tbl">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Instansi / Pelanggan</th>
          <th>Telepon</th>
          <th>Alamat</th>
          <th>Status</th>
          <th style="text-align:center;">Tindakan</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pelanggans as $p)
        @php $used = $p->digunakan(); @endphp
        <tr>
          <td class="font-num" style="font-weight:700;font-size:0.8125rem;color:var(--accent);">{{ $p->no_pelanggan }}</td>
          <td style="font-weight:600;">{{ $p->nama }}</td>
          <td class="font-num" style="font-size:0.8rem;color:var(--muted);">{{ $p->tlp ?: '-' }}</td>
          <td style="font-size:0.8rem;color:var(--muted);max-width:240px;">{{ $p->alamat ?: '-' }}</td>
          <td>
            <span class="{{ $p->is_active ? 'badge-lunas' : '' }}" style="padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;{{ ! $p->is_active ? 'background:var(--tint);color:var(--muted);border:1px solid var(--border);' : '' }}">
              {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td style="text-align:center;white-space:nowrap;">
            <div style="display:inline-flex;gap:6px;align-items:center;">
              <a href="{{ route('master.pelanggan.edit', $p) }}" class="btn-outline" style="font-size:0.75rem;min-height:36px;padding:4px 10px;" id="btn-ubah-{{ $p->id }}">
                <i class="ph ph-pencil-simple" aria-hidden="true"></i> Ubah
              </a>
              @if($used)
              <button type="button" class="btn-danger" style="font-size:0.75rem;min-height:36px;padding:4px 10px;"
                      id="btn-hapus-{{ $p->id }}" disabled title="Sudah digunakan dalam transaksi">
                <i class="ph ph-lock-simple" aria-hidden="true"></i> Hapus
              </button>
              @else
              <button type="button" class="btn-danger" style="font-size:0.75rem;min-height:36px;padding:4px 10px;"
                      id="btn-hapus-{{ $p->id }}"
                      @click="openDelete('{{ route('master.pelanggan.destroy', $p) }}', '{{ addslashes($p->nama) }}')">
                <i class="ph ph-trash" aria-hidden="true"></i> Hapus
              </button>
              @endif
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($pelanggans->hasPages())
  <div style="display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;margin-top:16px;">
    <a href="{{ $pelanggans->previousPageUrl() }}" class="page-link {{ $pelanggans->onFirstPage() ? 'disabled' : '' }}">&laquo;</a>
    @foreach($pelanggans->getUrlRange(1, $pelanggans->lastPage()) as $page => $url)
    <a href="{{ $url }}" class="page-link {{ $pelanggans->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
    @endforeach
    <a href="{{ $pelanggans->nextPageUrl() }}" class="page-link {{ ! $pelanggans->hasMorePages() ? 'disabled' : '' }}">&raquo;</a>
  </div>
  @endif
  @endif

  <!-- Modal Konfirmasi Hapus -->
  <div x-show="deleteModal" x-cloak class="modal-overlay" @click.self="deleteModal = false" @keydown.escape.window="deleteModal = false" role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Pelanggan">
    <div class="modal-box" @click.stop style="max-width:420px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-warning" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;">Hapus Data Pelanggan</h2>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
        Yakin ingin menghapus pelanggan <strong style="color:var(--text);" x-text="deleteName"></strong>?
      </p>
      <form :action="deleteUrl" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
        @csrf @method('DELETE')
        <button type="button" class="btn-outline" @click="deleteModal = false">Batal</button>
        <button type="submit" class="btn-danger"><i class="ph ph-trash" aria-hidden="true"></i> Ya, Hapus</button>
      </form>
    </div>
  </div>
</div>
@endsection

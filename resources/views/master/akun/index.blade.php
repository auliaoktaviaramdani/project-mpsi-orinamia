@extends('layouts.simorin')
@section('title', 'Manajemen Akun Pengguna')

@php use App\Support\Fmt; @endphp

@section('content')
<div style="max-width:1100px;margin:0 auto;display:flex;flex-direction:column;gap:20px;"
  x-data="{
       deleteModal: false,
       deleteUrl: '',
       deleteName: '',
       openDelete(url, name) {
         this.deleteUrl = url;
         this.deleteName = name;
         this.deleteModal = true;
       }
     }">

  <!-- Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <h1 class="font-editorial" style="font-size:1.75rem;font-weight:600;color:var(--text);letter-spacing:-0.01em;">
        Manajemen Akun Pengguna
      </h1>
      <p style="font-size:0.875rem;color:var(--muted);margin-top:4px;">
        Wewenang khusus Owner / Pimpinan untuk mengatur akun Admin Operasional dan akses sistem SIMORIN. Akun yang telah mencatat transaksi dikunci demi integritas audit.
      </p>
    </div>
    <div>
      <a href="{{ route('akun.create') }}" class="btn-primary" id="btn-tambah-akun">
        <i class="ph ph-plus-circle" style="font-size:1.05rem;" aria-hidden="true"></i>
        Tambah Akun Baru
      </a>
    </div>
  </div>
  <form method="GET" action="{{ route('akun.index') }}" style="display:flex;gap:8px;">
    <input type="search" name="q" value="{{ $search }}" class="form-input"
      style="flex:1;min-height:40px;padding:0 12px;" placeholder="Cari nama, username, atau peran...">
    <button type="submit" class="btn-primary">Cari</button>
    @if($search !== '')
    <a href="{{ route('akun.index') }}" class="btn-outline">Reset</a>
    @endif
  </form>
  <!-- User Table Panel -->
  <div class="panel">
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
      <div style="display:flex;align-items:center;gap:8px;">
        <i class="ph-duotone ph-users-three" style="font-size:1.2rem;color:var(--accent);" aria-hidden="true"></i>
        <h2 style="font-size:0.9375rem;font-weight:700;color:var(--text);">
          Daftar Pengguna Sistem
        </h2>
      </div>
      <span style="font-size:0.75rem;color:var(--muted);">
        Total: <strong class="font-num" style="color:var(--text);">{{ $akuns->count() }}</strong> akun terdaftar
      </span>
    </div>

    @if($akuns->isEmpty() && $search !== '')
    <div style="padding:40px 24px;text-align:center;color:var(--muted);">
      Tidak ada akun yang cocok dengan "{{ $search }}".
    </div>
    @elseif($akuns->isEmpty())
    <div style="padding:56px 24px;text-align:center;">
      <i class="ph-duotone ph-user-circle-plus" style="font-size:2.75rem;color:var(--muted);display:block;margin-bottom:12px;" aria-hidden="true"></i>
      <p style="font-size:0.9375rem;font-weight:600;color:var(--text);margin-bottom:4px;">
        Belum ada data akun pengguna
      </p>
      <p style="font-size:0.8125rem;color:var(--muted);margin-bottom:16px;">
        Tambahkan akun pengguna baru untuk memberikan akses ke sistem SIMORIN.
      </p>
      <a href="{{ route('akun.create') }}" class="btn-primary">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Tambah Akun
      </a>
    </div>
    @else
    <div style="overflow-x:auto;">
      <table class="tbl" style="width:100%;border-collapse:collapse;text-align:left;">
        <thead>
          <tr>
            <th style="width:26%;">Nama Lengkap</th>
            <th style="width:18%;">Username</th>
            <th style="width:18%;text-align:center;">Peran (Role)</th>
            <th style="width:18%;">Tanggal Pendaftaran</th>
            <th style="width:20%;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($akuns as $u)
          @php $terpakai = $u->digunakan(); @endphp
          <tr>
            <td>
              <div style="font-weight:600;color:var(--text);">{{ $u->name }}</div>
              @if($u->id === auth()->id())
              <span style="display:inline-flex;align-items:center;gap:4px;font-size:0.6875rem;font-weight:600;color:var(--accent);background:var(--tint);padding:2px 8px;border-radius:4px;margin-top:3px;">
                <i class="ph ph-check-circle" aria-hidden="true"></i>
                Akun Anda Saat Ini
              </span>
              @endif
            </td>
            <td>
              <span class="font-num" style="font-size:0.85rem;color:var(--muted);">
                {{ $u->username }}
              </span>
            </td>
            <td style="text-align:center;">
              @if($u->role === 'owner')
              <span class="badge-pill-role" style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:6px;font-size:0.75rem;font-weight:700;background:var(--tint);color:var(--accent);border:1px solid var(--border);">
                <i class="ph-duotone ph-crown" aria-hidden="true"></i>
                Owner / Pimpinan
              </span>
              @else
              <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:6px;font-size:0.75rem;font-weight:600;background:var(--info-bg);color:var(--info);border:1px solid var(--info-border);">
                <i class="ph ph-shield-check" aria-hidden="true"></i>
                Admin Operasional
              </span>
              @endif
            </td>
            <td>
              <span class="font-num" style="font-size:0.8125rem;color:var(--muted);">
                {{ Fmt::tglPendek($u->created_at) }}
              </span>
            </td>
            <td style="text-align:center;">
              <div style="display:inline-flex;align-items:center;gap:8px;">
                <a href="{{ route('akun.edit', $u) }}" class="btn-outline" style="min-height:36px;padding:4px 12px;font-size:0.75rem;">
                  <i class="ph ph-pencil-simple" aria-hidden="true"></i>
                  Ubah
                </a>

                @if($u->id !== auth()->id())
                @if($terpakai)
                <button type="button" class="btn-danger" style="min-height:36px;padding:4px 12px;font-size:0.75rem;"
                  disabled title="Akun tidak dapat dihapus karena sudah tercatat pada transaksi">
                  <i class="ph ph-lock-simple" aria-hidden="true"></i>
                  Terkunci
                </button>
                @else
                <button type="button" class="btn-danger" style="min-height:36px;padding:4px 12px;font-size:0.75rem;"
                  @click="openDelete('{{ route('akun.destroy', $u) }}', '{{ addslashes($u->name) }}')"
                  id="btn-hapus-akun-{{ $u->id }}">
                  <i class="ph ph-trash" aria-hidden="true"></i>
                  Hapus
                </button>
                @endif
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>

  <!-- Modal Konfirmasi Hapus Akun -->
  <div x-show="deleteModal" x-cloak class="modal-overlay"
    @click.self="deleteModal = false"
    @keydown.escape.window="deleteModal = false"
    role="dialog" aria-modal="true" aria-label="Konfirmasi Hapus Akun">
    <div class="modal-box" @click.stop style="max-width:420px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:8px;background:var(--danger-bg);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <i class="ph-duotone ph-warning" aria-hidden="true"></i>
        </div>
        <h2 style="font-size:1.05rem;font-weight:700;color:var(--text);">Hapus Akun Pengguna</h2>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);line-height:1.55;margin-bottom:20px;">
        Apakah Anda yakin ingin menghapus akun <strong style="color:var(--text);" x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.
      </p>
      <form :action="deleteUrl" method="POST" style="display:flex;justify-content:flex-end;gap:10px;">
        @csrf
        @method('DELETE')
        <button type="button" class="btn-outline" @click="deleteModal = false">Batal</button>
        <button type="submit" class="btn-danger" id="btn-konfirmasi-hapus-akun">
          <i class="ph ph-trash" aria-hidden="true"></i>
          Ya, Hapus Akun
        </button>
      </form>
    </div>
  </div>

</div>
@endsection
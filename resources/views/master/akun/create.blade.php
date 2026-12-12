@extends('layouts.simorin')
@section('title', 'Tambah Akun Pengguna')

@section('content')
<div style="max-width:560px;margin:0 auto;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="{{ route('akun.index') }}" class="btn-outline" style="min-height:40px;padding:4px 12px;font-size:0.8rem;" aria-label="Kembali ke Daftar Akun">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali
    </a>
    <div>
      <h1 class="font-editorial" style="font-size:1.5rem;font-weight:600;">Tambah Akun Pengguna</h1>
      <p style="font-size:0.8rem;color:var(--muted);">Daftarkan akun baru untuk staf admin atau pemilik Orinamia.</p>
    </div>
  </div>

  <div class="panel" style="padding:24px;">
    <form action="{{ route('akun.store') }}" method="POST" x-data="{ showPw: false, showConfirm: false, submitting: false }" @submit="submitting = true">
      @csrf

      <div style="margin-bottom:16px;">
        <label class="form-label" for="name">Nama Lengkap <span style="color:var(--danger);">*</span></label>
        <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" required placeholder="Contoh: Siti Rahmawati" autofocus>
        @error('name')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;">
        <label class="form-label" for="username">Username Akun <span style="color:var(--danger);">*</span></label>
        <input type="text" id="username" name="username" class="form-input font-num" value="{{ old('username') }}" required placeholder="Contoh: sitirahma">
        @error('username')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;">
        <label class="form-label" for="role">Peran Akses (Role) <span style="color:var(--danger);">*</span></label>
        <select id="role" name="role" class="form-input" required>
          <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin Operasional (Input pesanan, pembayaran, pembelian, kelola master)</option>
          <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner / Pimpinan (Mengatur akun admin, memantau transaksi dan laporan)</option>
        </select>
        @error('role')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;">
        <label class="form-label" for="password">Kata Sandi (Password) <span style="color:var(--danger);">*</span></label>
        <div style="position:relative;display:flex;align-items:center;">
          <input :type="showPw ? 'text' : 'password'" id="password" name="password" class="form-input" style="padding-right:48px;" required placeholder="Minimal 6 karakter">
          <button type="button" class="btn-icon-input" @click="showPw = !showPw"
                  :aria-label="showPw ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                  :aria-pressed="showPw ? 'true' : 'false'">
            <i :class="showPw ? 'ph ph-eye-slash' : 'ph ph-eye'" aria-hidden="true"></i>
          </button>
        </div>
        @error('password')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:24px;">
        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi <span style="color:var(--danger);">*</span></label>
        <div style="position:relative;display:flex;align-items:center;">
          <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" class="form-input" style="padding-right:48px;" required placeholder="Ketik ulang kata sandi">
          <button type="button" class="btn-icon-input" @click="showConfirm = !showConfirm"
                  :aria-label="showConfirm ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                  :aria-pressed="showConfirm ? 'true' : 'false'">
            <i :class="showConfirm ? 'ph ph-eye-slash' : 'ph ph-eye'" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('akun.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-primary" id="btn-simpan-akun" :disabled="submitting">
          <i :class="submitting ? 'ph ph-spinner-gap spin' : 'ph ph-floppy-disk'" aria-hidden="true"></i>
          <span x-text="submitting ? 'Menyimpan...' : 'Simpan Akun'"></span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

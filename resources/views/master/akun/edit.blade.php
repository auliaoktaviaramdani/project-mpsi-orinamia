@extends('layouts.simorin')
@section('title', 'Ubah Akun Pengguna')

@section('content')
<div style="max-width:560px;margin:0 auto;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="{{ route('akun.index') }}" class="btn-outline" style="min-height:40px;padding:4px 12px;font-size:0.8rem;" aria-label="Kembali ke Daftar Akun">
      <i class="ph ph-arrow-left" aria-hidden="true"></i>
      Kembali
    </a>
    <div>
      <h1 class="font-editorial" style="font-size:1.5rem;font-weight:600;">Ubah Akun Pengguna</h1>
      <p style="font-size:0.8rem;color:var(--muted);">Memperbarui informasi pengguna: <span style="font-weight:600;color:var(--text);">{{ $akun->name }}</span></p>
    </div>
  </div>

  <div class="panel" style="padding:24px;">
    <form action="{{ route('akun.update', $akun) }}" method="POST" x-data="{ showPw: false, showConfirm: false, submitting: false }" @submit="submitting = true">
      @csrf
      @method('PUT')

      <div style="margin-bottom:16px;">
        <label class="form-label" for="name">Nama Lengkap <span style="color:var(--danger);">*</span></label>
        <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $akun->name) }}" required autofocus>
        @error('name')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;">
        <label class="form-label" for="username">Username Akun <span style="color:var(--danger);">*</span></label>
        <input type="text" id="username" name="username" class="form-input font-num" value="{{ old('username', $akun->username) }}" required>
        @error('username')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;">
        <label class="form-label" for="role">Peran Akses (Role) <span style="color:var(--danger);">*</span></label>
        @if($akun->id === auth()->id())
          <input type="hidden" name="role" value="{{ $akun->role }}">
          <select id="role" class="form-input" disabled aria-disabled="true">
            <option value="owner" selected>Owner / Pimpinan</option>
          </select>
          <span style="display:block;font-size:0.75rem;color:var(--muted);margin-top:4px;">Peran akun Owner yang sedang Anda gunakan terkunci agar akses pimpinan tetap terjaga.</span>
        @else
          <select id="role" name="role" class="form-input" required>
            <option value="admin" {{ old('role', $akun->role) === 'admin' ? 'selected' : '' }}>Admin Operasional</option>
            <option value="owner" {{ old('role', $akun->role) === 'owner' ? 'selected' : '' }}>Owner / Pimpinan</option>
          </select>
        @endif
        @error('role')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:16px;padding-top:14px;border-top:1px dashed var(--border);">
        <label class="form-label" for="password">Kata Sandi Baru (Opsional)</label>
        <div style="position:relative;display:flex;align-items:center;">
          <input :type="showPw ? 'text' : 'password'" id="password" name="password" class="form-input" style="padding-right:48px;" placeholder="Kosongkan jika tidak ingin mengubah password">
          <button type="button" class="btn-icon-input" @click="showPw = !showPw"
                  :aria-label="showPw ? 'Sembunyikan kata sandi baru' : 'Tampilkan kata sandi baru'"
                  :aria-pressed="showPw ? 'true' : 'false'">
            <i :class="showPw ? 'ph ph-eye-slash' : 'ph ph-eye'" aria-hidden="true"></i>
          </button>
        </div>
        <span style="display:block;font-size:0.75rem;color:var(--muted);margin-top:4px;">Biarkan kosong jika kata sandi saat ini tetap dipertahankan.</span>
        @error('password')<p style="color:var(--danger);font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
      </div>

      <div style="margin-bottom:24px;">
        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
        <div style="position:relative;display:flex;align-items:center;">
          <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" class="form-input" style="padding-right:48px;" placeholder="Ulangi kata sandi baru">
          <button type="button" class="btn-icon-input" @click="showConfirm = !showConfirm"
                  :aria-label="showConfirm ? 'Sembunyikan konfirmasi kata sandi baru' : 'Tampilkan konfirmasi kata sandi baru'"
                  :aria-pressed="showConfirm ? 'true' : 'false'">
            <i :class="showConfirm ? 'ph ph-eye-slash' : 'ph ph-eye'" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('akun.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-primary" id="btn-update-akun" :disabled="submitting">
          <i :class="submitting ? 'ph ph-spinner-gap spin' : 'ph ph-floppy-disk'" aria-hidden="true"></i>
          <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

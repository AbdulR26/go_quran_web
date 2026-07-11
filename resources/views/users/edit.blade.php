@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('styles')
<style>
    .form-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 991px) {
        .form-container {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-control {
        width: 100%;
        padding: 12px 18px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background-color: #f8fafc;
        font-size: 14.5px;
        color: var(--text-dark);
        outline: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #6366f1;
        background-color: white;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        font-weight: 500;
        margin-top: 6px;
        display: block;
    }

    /* Premium Checkbox Card */
    .role-selection-card {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .role-selection-card:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
    }

    .role-selection-card input[type="checkbox"] {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        accent-color: #6366f1;
        cursor: pointer;
    }

    .role-info {
        display: flex;
        flex-direction: column;
    }

    .role-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
        text-transform: capitalize;
    }

    .role-desc {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .btn-submit {
        width: 100%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14.5px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.45);
    }

    .btn-back {
        width: 100%;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 14px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14.5px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 30px;">
    <a href="{{ route('users.index') }}" style="text-decoration: none; color: var(--text-muted); font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: color 0.2s;" onmouseover="this.style.color='#6366f1'" onmouseout="this.style.color='var(--text-muted)'">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
    <h1 style="margin: 10px 0 0 0; font-size: 26px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px;">Ubah Pengguna: {{ $user->name }}</h1>
    <p style="margin: 6px 0 0 0; font-size: 14px; color: var(--text-muted); font-weight: 500;">Perbarui informasi profil pengguna dan sesuaikan peranan hak aksesnya.</p>
</div>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-container">
        <!-- Left: User Details Card -->
        <div class="card-custom">
            <h2 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 24px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                <i class="bi bi-person-fill text-primary-color" style="margin-right: 6px;"></i> Informasi Profil
            </h2>

            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap pengguna" required autocomplete="name">
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="contoh: user@example.com" required autocomplete="email">
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi baru (kosongkan jika tidak diubah)" autocomplete="new-password">
                <small style="display: block; margin-top: 6px; color: var(--text-muted); font-weight: 500; font-size: 12px;">Biarkan kosong jika Anda tidak ingin mengubah kata sandi saat ini.</small>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div class="form-group" style="margin-bottom: 0;">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
            </div>
        </div>

        <!-- Right: Role & Actions Card -->
        <div>
            <!-- Roles Card -->
            <div class="card-custom" style="margin-bottom: 20px;">
                <h2 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                    <i class="bi bi-shield-lock-fill text-primary-color" style="margin-right: 6px;"></i> Hak Akses (Role)
                </h2>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Pilih Peranan Pengguna</label>
                    
                    @foreach($roles as $role)
                        @php
                            $description = '';
                            if($role->name === 'admin') $description = 'Akses penuh ke semua fitur dan pengaturan sistem.';
                            elseif($role->name === 'penulis') $description = 'Menulis dan mengelola materi panduan serta artikel.';
                            elseif($role->name === 'user') $description = 'Akses reguler untuk membaca & memanfaatkan API.';
                            
                            $hasRole = is_array(old('roles')) 
                                ? in_array($role->name, old('roles')) 
                                : $user->hasRole($role->name);
                        @endphp
                        
                        <label class="role-selection-card">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ $hasRole ? 'checked' : '' }}>
                            <div class="role-info">
                                <span class="role-name">{{ $role->name }}</span>
                                <span class="role-desc">{{ $description }}</span>
                            </div>
                        </label>
                    @endforeach

                    @error('roles')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card-custom">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle"></i> Perbarui Pengguna
                </button>
                <a href="{{ route('users.index') }}" class="btn-back">
                    Batal
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

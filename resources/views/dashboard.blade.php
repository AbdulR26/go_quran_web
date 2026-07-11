@extends('layouts.app')

@section('title', 'Dasbor Utama')

@section('styles')
<style>
    /* Profile Banner */
    .profile-banner {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .avatar-large {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        background: var(--primary-gradient);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        font-weight: 700;
        color: white;
    }

    .profile-details h2 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .profile-details p {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Grid Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2.2fr 0.8fr;
        gap: 30px;
    }

    @media (max-width: 991px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Role Badges */
    .role-section-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }

    .badge-admin { background-color: rgba(245, 158, 11, 0.12); color: #d97706; }
    .badge-penulis { background-color: rgba(236, 72, 153, 0.12); color: #db2777; }
    .badge-user { background-color: rgba(16, 185, 129, 0.12); color: #059669; }

    /* Controls Grid */
    .admin-controls-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-top: 20px;
    }

    .control-card-btn {
        background-color: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .control-card-btn:hover {
        border-color: var(--primary-color);
        background-color: var(--white);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 41, 112, 0.08);
    }

    .control-card-icon {
        font-size: 20px;
        color: var(--primary-color);
    }

    .control-card-title {
        font-weight: 600;
        font-size: 14px;
    }

    .control-card-desc {
        font-size: 12px;
        color: var(--text-muted);
        line-height: 1.4;
    }

    /* Penulis Editor */
    .editor-section {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .editor-input {
        width: 100%;
        background-color: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 12px 16px;
        color: var(--text-dark);
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
    }

    .editor-input:focus {
        border-color: var(--primary-color);
        background-color: var(--white);
        box-shadow: 0 0 0 3px rgba(31, 41, 112, 0.08);
    }

    .editor-textarea {
        height: 120px;
        resize: none;
    }

    .btn-save-draft {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        align-self: flex-start;
        transition: all 0.2s ease;
        box-shadow: 0 4px 10px rgba(31, 41, 112, 0.25);
    }

    .btn-save-draft:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(31, 41, 112, 0.35);
    }

    /* User Info Rows */
    .user-info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 16px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }

    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: var(--text-muted);
    }

    .info-value {
        font-weight: 600;
    }

    /* Stats sidebar cards */
    .stats-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .stat-card-custom {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    @media (max-width: 576px) {
        .profile-banner {
            flex-direction: column;
            text-align: center;
            align-items: center;
            padding: 20px;
        }
    }
</style>
@endsection

@section('content')

    <!-- Profile Banner -->
    <div class="profile-banner">
        <div class="avatar-large">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="profile-details">
            <p class="text-primary-color" style="font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px;">Selamat Datang Kembali</p>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <!-- Main Workspace Dashboard Grid -->
    <div class="dashboard-grid">
        
        <!-- Left Column: Role Panel -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Administrator Panel -->
            @if ($user->hasRole('admin'))
                <div class="card-custom">
                    <span class="role-section-badge badge-admin">Administrator</span>
                    <h3 class="widget-title" style="font-size: 18px; font-weight: 600; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-shield-lock text-primary-color"></i>
                        Kontrol Sistem Utama
                    </h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.5;">
                        Anda login sebagai Administrator. Anda memiliki akses penuh untuk melakukan konfigurasi sistem, memantau audit log, dan mengelola database aplikasi Go Qur'an.
                    </p>
                    
                    <div class="admin-controls-grid">
                        <div class="control-card-btn">
                            <i class="bi bi-people-fill control-card-icon"></i>
                            <span class="control-card-title">Manajemen Pengguna</span>
                            <span class="control-card-desc">Atur peran, hak akses, dan detail akun pengguna</span>
                        </div>
                        <div class="control-card-btn">
                            <i class="bi bi-sliders control-card-icon"></i>
                            <span class="control-card-title">Konfigurasi Portal</span>
                            <span class="control-card-desc">Atur parameter global aplikasi dan tema</span>
                        </div>
                        <div class="control-card-btn">
                            <i class="bi bi-journal-text control-card-icon"></i>
                            <span class="control-card-title">Audit Log Aktivitas</span>
                            <span class="control-card-desc">Pantau aktivitas mencurigakan dan log masuk</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Penulis Panel -->
            @if ($user->hasRole('penulis'))
                <div class="card-custom">
                    <span class="role-section-badge badge-penulis">Penulis / Writer</span>
                    <h3 class="widget-title" style="font-size: 18px; font-weight: 600; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-pencil-square text-primary-color"></i>
                        Buat Draft Artikel Baru
                    </h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.5;">
                        Tulis dan simpan artikel, artikel tafsir, atau publikasi berkala baru ke dalam database portal Go Qur'an.
                    </p>

                    <div class="editor-section">
                        <input type="text" class="editor-input" placeholder="Tulis Judul Artikel Baru...">
                        <textarea class="editor-input editor-textarea" placeholder="Tulis isi tulisan Anda di sini secara lengkap..."></textarea>
                        <button type="button" class="btn-save-draft">Simpan Draft Tulisan</button>
                    </div>
                </div>
            @endif

            <!-- Standard User Panel -->
            @if ($user->hasRole('user'))
                <div class="card-custom">
                    <span class="role-section-badge badge-user">Pengguna Standar</span>
                    <h3 class="widget-title" style="font-size: 18px; font-weight: 600; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-person-badge text-primary-color"></i>
                        Informasi Profil Akun Anda
                    </h3>
                    
                    <div class="user-info-list">
                        <div class="info-row">
                            <span class="info-label">Nama Lengkap</span>
                            <span class="info-value">{{ $user->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Alamat Email</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status Verifikasi</span>
                            <span class="info-value" style="color: var(--primary-color);">Aktif</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Peran Pengguna</span>
                            <span class="info-value" style="text-transform: capitalize;">{{ $user->roles->pluck('name')->implode(', ') }}</span>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: Sidebar Stats -->
        <div class="stats-stack">
            <div class="card-custom" style="padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 16px; text-transform: uppercase; color: var(--text-dark); letter-spacing: 0.5px;">
                    Statistik Singkat
                </h4>
                
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @if ($user->hasRole('admin'))
                        <div class="stat-card-custom">
                            <div class="stat-value">1,254</div>
                            <div class="stat-label">Pengguna Aktif</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-value">99.98%</div>
                            <div class="stat-label">Sistem Uptime</div>
                        </div>
                    @elseif ($user->hasRole('penulis'))
                        <div class="stat-card-custom">
                            <div class="stat-value">14</div>
                            <div class="stat-label">Artikel Terbit</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-value">3</div>
                            <div class="stat-label">Draft Menunggu</div>
                        </div>
                    @else
                        <div class="stat-card-custom">
                            <div class="stat-value">120</div>
                            <div class="stat-label">Kunjungan Bulan Ini</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-value">Level 1</div>
                            <div class="stat-label">Keamanan Akun</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection

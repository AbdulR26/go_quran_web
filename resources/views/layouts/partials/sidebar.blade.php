<aside class="app-sidebar">
    <!-- Brand Info -->
    <div class="sidebar-brand">
        <img src="{{ asset('logo2.png') }}" alt="Logo" class="sidebar-brand-logo">
        <div class="brand-details">
            <span class="brand-name">Go Qur'an</span>
            <span class="brand-subtitle">Management System</span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="sidebar-nav">
        <li class="nav-title">Menu Utama</li>
        
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dasbor</span>
            </a>
        </li>

        @if(auth()->check())
            @if(auth()->user()->hasRole('admin'))
                <li class="nav-title">Administrator</li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ Route::is('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('activity-logs.index') }}" class="nav-link {{ Route::is('activity-logs.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-check"></i>
                        <span>Audit Log Keamanan</span>
                    </a>
                </li>
            @endif

            @if(auth()->user()->hasRole('penulis') || auth()->user()->hasRole('admin'))
                <li class="nav-title">Konten</li>
                <li class="nav-item">
                    <a href="{{ route('articles.index') }}" class="nav-link {{ Route::is('articles.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Artikel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('guides.index') }}" class="nav-link {{ Route::is('guides.*') ? 'active' : '' }}">
                        <i class="bi bi-book-half"></i>
                        <span>Panduan Ibadah</span>
                    </a>
                </li>
                @if(auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}" class="nav-link {{ Route::is('categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                @endif
            @endif
        @endif

        <li class="nav-title">Sistem</li>
        <li class="nav-item">
            <a href="#" class="nav-link">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>
        </li>
    </ul>

    <!-- Sidebar User Footer -->
    @if(auth()->check())
        <div class="sidebar-user-footer">
            <div class="footer-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="footer-user-info">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-role">
                    @foreach (auth()->user()->roles as $role)
                        {{ $role->name }}
                    @endforeach
                </span>
            </div>
        </div>
    @endif
</aside>

<style>
    .app-sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: var(--primary-gradient);
        color: var(--white);
        display: flex;
        flex-direction: column;
        z-index: 100;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .sidebar-brand {
        height: var(--header-height);
        display: flex;
        align-items: center;
        padding: 0 24px;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sidebar-brand-logo {
        height: 36px;
        width: 36px;
        object-fit: contain;
        background-color: var(--white);
        border-radius: 8px;
        padding: 4px;
    }

    .brand-details {
        display: flex;
        flex-direction: column;
    }

    .brand-name {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .brand-subtitle {
        font-size: 10px;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        font-weight: 500;
        margin-top: -2px;
    }

    .sidebar-nav {
        list-style: none;
        padding: 24px 16px;
        flex-grow: 1;
        overflow-y: auto;
    }

    .nav-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.4);
        margin: 20px 0 8px 12px;
    }

    .nav-title:first-child {
        margin-top: 0;
    }

    .nav-item {
        margin-bottom: 4px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        color: rgba(255, 255, 255, 0.75);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .nav-link i {
        font-size: 18px;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08);
        color: var(--white);
        padding-left: 16px;
    }

    .nav-link.active {
        background-color: var(--white);
        color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-weight: 600;
    }

    .sidebar-user-footer {
        padding: 20px 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        background-color: rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .footer-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--white);
        color: var(--primary-color);
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        font-size: 16px;
    }

    .footer-user-info {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .user-name {
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }

    .user-role {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.6);
        text-transform: capitalize;
    }

    /* Small Screen Handling */
    @media (max-width: 991px) {
        .app-sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar-active .app-sidebar {
            transform: translateX(0);
        }
    }
</style>

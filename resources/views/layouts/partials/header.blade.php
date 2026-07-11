<header class="app-header">
    <div class="header-left">
        <!-- Sidebar Toggle -->
        <button type="button" id="sidebarToggle" class="btn-icon">
            <i class="bi bi-list"></i>
        </button>

        <!-- Current View Title / Breadcrumbs -->
        <div class="header-title">
            @yield('title', 'Dasbor Utama')
        </div>
    </div>

    <div class="header-right">
        <!-- Search bar -->
        <div class="header-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari data Quran, pengguna...">
        </div>

        <!-- User Dropdown & Action -->
        @if(auth()->check())
            <div class="header-user-wrapper">
                <span class="user-welcome">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout-header">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        @endif
    </div>
</header>

<style>
    .app-header {
        height: var(--header-height);
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width);
        background-color: var(--white);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        z-index: 90;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .btn-icon {
        background: none;
        border: none;
        font-size: 24px;
        color: var(--primary-color);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .btn-icon:hover {
        background-color: var(--primary-light);
    }

    .header-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .header-search {
        position: relative;
        display: flex;
        align-items: center;
    }

    .header-search i {
        position: absolute;
        left: 14px;
        color: var(--text-muted);
        font-size: 14px;
    }

    .header-search input {
        background-color: var(--bg-main);
        border: 1px solid transparent;
        border-radius: 20px;
        padding: 10px 16px 10px 40px;
        font-size: 13px;
        width: 250px;
        outline: none;
        color: var(--text-dark);
        transition: all 0.2s ease;
    }

    .header-search input:focus {
        background-color: var(--white);
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(31, 41, 112, 0.1);
        width: 280px;
    }

    .header-user-wrapper {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .user-welcome {
        font-size: 14px;
        color: var(--text-dark);
    }

    .btn-logout-header {
        background-color: var(--primary-light);
        color: var(--primary-color);
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .btn-logout-header:hover {
        background-color: var(--primary-color);
        color: var(--white);
    }

    /* Small Screen Handling */
    @media (max-width: 991px) {
        .app-header {
            left: 0;
            padding: 0 20px;
        }
        .header-search {
            display: none;
        }
    }
</style>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root {
        --primary-color: #1F2970;
        --primary-gradient: linear-gradient(135deg, #1F2970 0%, #3746a6 100%);
        --primary-light: rgba(31, 41, 112, 0.08);
        --primary-light-hover: rgba(31, 41, 112, 0.15);
        --bg-main: #f3f4f6;
        --white: #ffffff;
        --text-dark: #111827;
        --text-muted: #6b7280;
        --border-color: #e5e7eb;
        
        --sidebar-width: 280px;
        --header-height: 70px;
    }

    body.sidebar-mini {
        --sidebar-width: 80px;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Outfit', sans-serif;
    }

    body {
        background-color: var(--bg-main);
        color: var(--text-dark);
        min-height: 100vh;
        display: flex;
    }

    /* Layout Wrapper */
    .app-wrapper {
        display: flex;
        width: 100%;
    }

    /* Main Content Area */
    .main-panel {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        min-height: 100vh;
        margin-left: var(--sidebar-width);
        width: calc(100% - var(--sidebar-width));
        transition: all 0.3s ease;
    }

    .content-wrapper {
        flex-grow: 1;
        padding: 30px;
        margin-top: var(--header-height);
        overflow-y: auto;
    }

    /* Cards & Base Styling */
    .card-custom {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    /* Utilities */
    .text-primary-color {
        color: var(--primary-color) !important;
    }
    
    .bg-primary-gradient {
        background: var(--primary-gradient) !important;
    }

    /* Scrollbars */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: rgba(31, 41, 112, 0.2);
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: var(--primary-color);
    }

    /* Sidebar Backdrop Overlay */
    .sidebar-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(13, 18, 51, 0.4);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 95;
        transition: all 0.3s ease;
    }

    .sidebar-active .sidebar-backdrop {
        display: block;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .main-panel {
            margin-left: 0;
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 16px;
            margin-top: calc(var(--header-height) - 10px);
        }
        .app-header {
            padding: 0 16px;
        }
    }

    /* Sidebar Mini Styles (Collapsible Desktop View) */
    body.sidebar-mini .brand-details,
    body.sidebar-mini .sidebar-nav .nav-title,
    body.sidebar-mini .sidebar-nav .nav-link span,
    body.sidebar-mini .sidebar-user-footer .footer-user-info {
        display: none !important;
    }

    body.sidebar-mini .sidebar-brand {
        justify-content: center;
        padding: 0;
    }

    body.sidebar-mini .sidebar-nav {
        padding: 24px 8px;
    }

    body.sidebar-mini .nav-link {
        justify-content: center;
        padding: 12px 0;
        gap: 0;
    }

    body.sidebar-mini .nav-link i {
        font-size: 20px;
        margin: 0;
    }

    body.sidebar-mini .sidebar-user-footer {
        justify-content: center;
        padding: 20px 0;
    }
</style>

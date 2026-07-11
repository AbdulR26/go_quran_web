<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Go Qur'an Management System</title>
    
    <!-- Partials Styles -->
    @include('layouts.partials.styles')
    
    <!-- Custom Page Styles -->
    @yield('styles')
</head>
<body>

    <div class="app-wrapper">
        <!-- Sidebar Backdrop Overlay -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar Navigation -->
        @include('layouts.partials.sidebar')

        <!-- Main Workspace -->
        <div class="main-panel">
            <!-- Header bar -->
            @include('layouts.partials.header')

            <!-- Main Content Area -->
            <main class="content-wrapper">
                @yield('content')
            </main>

            <!-- Footer bar -->
            @include('layouts.partials.footer')
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Partials Scripts -->
    @include('layouts.partials.scripts')

    <!-- Custom Page Scripts -->
    @yield('scripts')

</body>
</html>

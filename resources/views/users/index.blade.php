@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<style>
    /* DataTables Style Overrides */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 24px !important;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 6px 12px;
        background-color: var(--white);
        outline: none;
        font-weight: 500;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 8px 16px;
        margin-left: 10px;
        background-color: var(--white);
        outline: none;
        width: 250px;
        transition: all 0.2s ease;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 13px;
        color: var(--text-muted) !important;
        margin-top: 24px !important;
    }
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 24px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 14px !important;
        border-radius: 8px !important;
        border: 1px solid transparent !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
        color: white !important;
        border: 1px solid #4f46e5 !important;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        color: #4f46e5 !important;
        border: 1px solid #e2e8f0 !important;
    }
    table.dataTable {
        margin-top: 15px !important;
        margin-bottom: 15px !important;
        border-bottom: 1px solid var(--border-color) !important;
    }
    table.dataTable.no-footer {
        border-bottom: 1px solid var(--border-color) !important;
    }

    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-create-user {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .btn-create-user:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.45);
        color: white;
    }

    /* Stats System */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-num {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .stat-name {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
        margin-top: 2px;
    }

    /* Action Buttons & Badges */
    .badge-count {
        display: inline-block;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
    }

    .btn-edit {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }

    .btn-edit:hover {
        background-color: var(--primary-light-hover);
    }

    .btn-delete {
        background-color: rgba(239, 68, 68, 0.08);
        color: #ef4444;
        border: none;
    }

    .btn-delete:hover:not(:disabled) {
        background-color: rgba(239, 68, 68, 0.15);
    }

    /* Custom Table Styling */
    .custom-table {
        width: 100% !important;
        border-collapse: collapse;
        background: var(--white);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .custom-table th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.8px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .custom-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        color: #334155;
        font-size: 14px;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }
</style>
@endsection

@section('content')
<div class="header-actions">
    <div>
        <h1 class="page-title" style="margin: 0; font-size: 26px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px;">Manajemen Pengguna</h1>
        <p style="margin: 6px 0 0 0; font-size: 14px; color: var(--text-muted); font-weight: 500;">Kelola data pengguna, peranan (role), akses akun administrator, penulis, dan user biasa.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn-create-user">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna Baru
    </a>
</div>

<!-- Stats Row -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #e0e7ff; color: #4f46e5;">
            <i class="bi bi-people"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['total'] }}</span>
            <span class="stat-name">Total Pengguna</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #fee2e2; color: #ef4444;">
            <i class="bi bi-shield-lock"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['admin'] }}</span>
            <span class="stat-name">Administrator</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #fef3c7; color: #d97706;">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['penulis'] }}</span>
            <span class="stat-name">Penulis Konten</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">
            <i class="bi bi-person-workspace"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['user'] }}</span>
            <span class="stat-name">Regular User</span>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card-custom" style="padding: 24px 0;">
    <div style="padding: 0 24px 10px 24px;">
        <h2 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">Daftar Akun Pengguna</h2>
        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 0;">Semua pengguna terdaftar dengan peranannya dalam aplikasi.</p>
    </div>
    <div style="background: transparent; overflow-x: auto; padding: 0 24px;">
        <table id="users-table" class="display responsive nowrap custom-table" style="width:100%">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">Avatar</th>
                    <th>Nama & Email</th>
                    <th>Hak Akses (Role)</th>
                    <th>Tanggal Terdaftar</th>
                    <th style="text-align: center; width: 180px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('users.index') }}",
            columns: [
                { data: 'avatar', name: 'avatar', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name' },
                { data: 'roles', name: 'roles', orderable: false, searchable: false },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Lanjut",
                    previous: "Kembali"
                }
            }
        });

        // Delete Confirmation
        $(document).on('click', '.btn-confirm-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var name = $(this).data('name');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Akun \"" + name + "\" akan dihapus permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<!-- SweetAlert2 Toast Messages -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: "{{ session('success') }}",
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: "{{ session('error') }}",
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
    });
</script>
@endif
@endsection

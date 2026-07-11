@extends('layouts.app')

@section('title', 'Daftar Panduan Ibadah')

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

    .btn-create-guide {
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

    .btn-create-guide:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.45);
    }

    /* Modern Glassmorphic Cards & Stats */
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
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-name {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
    }

    /* Soft HSL Badges */
    .badge-status {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        border: 1px solid transparent;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .badge-draft { background-color: #f1f5f9; color: #475569; border-color: #e2e8f0; }
    .badge-published { background-color: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .badge-success { background-color: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .badge-warning { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }
    .badge-danger { background-color: #fef2f2; color: #dc2626; border-color: #fecaca; }

    .badge-count {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .thumbnail-img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 2px solid white;
        transition: all 0.2s ease;
    }
    
    tr:hover .thumbnail-img {
        transform: scale(1.05);
    }

    .action-group {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .btn-show { background-color: #f0f9ff; color: #0284c7; border-color: #e0f2fe; }
    .btn-show:hover { background-color: #e0f2fe; transform: translateY(-1px); }

    .btn-edit { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }
    .btn-edit:hover { background-color: #fef3c7; transform: translateY(-1px); }

    .btn-delete { background-color: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }
    .btn-delete:hover { background-color: #fee2e2; transform: translateY(-1px); }

    /* Table formatting */
    .custom-table {
        border-collapse: separate !important;
        border-spacing: 0 8px !important;
        background: transparent !important;
        width: 100% !important;
    }

    .custom-table th {
        background: transparent !important;
        color: #475569 !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 11px !important;
        letter-spacing: 1px !important;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 12px 16px !important;
    }

    .custom-table tbody tr {
        background: var(--white) !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
        border-radius: 12px !important;
        transition: all 0.2s ease;
    }

    .custom-table tbody tr:hover {
        transform: scale(1.005);
        box-shadow: 0 8px 15px rgba(0,0,0,0.04) !important;
    }

    .custom-table td {
        padding: 16px !important;
        border: none !important;
        vertical-align: middle !important;
    }

    .custom-table td:first-child {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
    }
    
    .custom-table td:last-child {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }

    /* Switch Styling */
    .form-switch .form-check-input {
        width: 2.8em !important;
        height: 1.5em !important;
        border-radius: 30px !important;
        transition: background-position 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
    }
</style>
@endsection

@section('content')
<div class="header-actions">
    <div>
        <h1 class="page-title" style="margin: 0; font-size: 26px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px;">Panduan Ibadah</h1>
        <p style="margin: 6px 0 0 0; font-size: 14px; color: var(--text-muted); font-weight: 500;">Kelola materi panduan ibadah (Sholat, Wudhu, Doa, dll) serta langkah-langkah tata caranya.</p>
    </div>
    <a href="{{ route('guides.create') }}" class="btn-create-guide">
        <i class="bi bi-plus-lg"></i> Tambah Panduan Baru
    </a>
</div>

<!-- Stats Row -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #e0e7ff; color: #4f46e5;">
            <i class="bi bi-book-half"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['total'] }}</span>
            <span class="stat-name">Total Panduan</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">
            <i class="bi bi-check2-circle"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['published'] }}</span>
            <span class="stat-name">Terbit</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #f1f5f9; color: #475569;">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['draft'] }}</span>
            <span class="stat-name">Draf</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #fef3c7; color: #d97706;">
            <i class="bi bi-star-fill"></i>
        </div>
        <div class="stat-info">
            <span class="stat-num">{{ $stats['featured'] }}</span>
            <span class="stat-name">Pilihan Utama</span>
        </div>
    </div>
</div>

<div style="background: transparent;">
    <table id="guides-table" class="display responsive nowrap custom-table" style="width:100%">
        <thead>
            <tr>
                <th style="width: 50px;">Thumbnail</th>
                <th>Judul Panduan</th>
                <th>Tipe</th>
                <th>Kategori</th>
                <th>Langkah</th>
                <th>Kesulitan</th>
                <th style="text-align: center; width: 80px;">Unggulan</th>
                <th>Status</th>
                <th style="text-align: center; width: 180px;">Aksi</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@section('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        var table = $('#guides-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('guides.index') }}",
            columns: [
                { data: 'thumbnail', name: 'thumbnail', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'type', name: 'type' },
                { data: 'category', name: 'category' },
                { data: 'steps_count', name: 'steps_count', orderable: false, searchable: false },
                { data: 'difficulty', name: 'difficulty' },
                { data: 'is_featured', name: 'is_featured', orderable: false, searchable: false, className: 'text-center' },
                { data: 'status', name: 'status' },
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

        // Toggle Featured Switch
        $(document).on('change', '.btn-toggle-featured', function() {
            var guideId = $(this).data('id');
            var isChecked = $(this).is(':checked');
            var checkbox = $(this);

            $.ajax({
                url: '/guides/' + guideId + '/toggle-featured',
                type: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }
                },
                error: function(xhr) {
                    checkbox.prop('checked', !isChecked);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat merubah status unggulan.'
                    });
                }
            });
        });

        // Delete Confirmation
        $(document).on('click', '.btn-confirm-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Panduan \"" + title + "\" akan dihapus (Soft Delete)!",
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
@endsection

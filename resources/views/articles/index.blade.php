@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<style>
    /* DataTables Style Overrides */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 20px !important;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 4px 8px;
        background-color: var(--white);
        outline: none;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 6px 12px;
        margin-left: 10px;
        background-color: var(--white);
        outline: none;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--primary-color);
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 13px;
        color: var(--text-muted) !important;
        margin-top: 20px !important;
    }
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 20px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 5px 10px !important;
        border-radius: 6px !important;
        border: 1px solid transparent !important;
        font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--primary-gradient) !important;
        color: white !important;
        border: 1px solid var(--primary-color) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: var(--primary-light) !important;
        color: var(--primary-color) !important;
        border: 1px solid var(--primary-light) !important;
    }
    table.dataTable {
        margin-top: 15px !important;
        margin-bottom: 15px !important;
        border-bottom: 1px solid var(--border-color) !important;
    }
    table.dataTable.no-footer {
        border-bottom: 1px solid var(--border-color) !important;
    }
    /* End of DataTables Overrides */
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-create-article {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(31, 41, 112, 0.25);
    }

    .btn-create-article:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(31, 41, 112, 0.35);
    }

    /* Grid statistics cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        font-weight: 700;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-num {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .stat-name {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Status Badges */
    .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .badge-draft { background-color: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; }
    .badge-pending { background-color: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
    .badge-published { background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .badge-rejected { background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Table styling */
    .table-container {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th, .custom-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        vertical-align: middle;
    }

    .custom-table th {
        background-color: var(--primary-light);
        color: var(--primary-color);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }

    .custom-table tr:hover {
        background-color: rgba(31, 41, 112, 0.01);
    }

    .thumbnail-img {
        width: 60px;
        height: 40px;
        border-radius: 6px;
        object-fit: cover;
        background-color: var(--bg-main);
    }

    .action-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-action {
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-show { background-color: var(--primary-light); color: var(--primary-color); }
    .btn-show:hover { background-color: var(--primary-color); color: white; }

    .btn-edit { background-color: rgba(245, 158, 11, 0.1); color: #d97706; }
    .btn-edit:hover { background-color: #d97706; color: white; }

    .btn-delete { background-color: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .btn-delete:hover { background-color: #ef4444; color: white; }

    .btn-approve { background-color: rgba(16, 185, 129, 0.12); color: #059669; }
    .btn-approve:hover { background-color: #059669; color: white; }

    .btn-reject { background-color: rgba(239, 68, 68, 0.12); color: #dc2626; }
    .btn-reject:hover { background-color: #dc2626; color: white; }

    .alert-custom {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
    }
    .alert-success-custom {
        background-color: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
</style>
@endsection

@section('content')

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert-custom alert-success-custom">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Header Actions -->
    <div class="header-actions">
        <div>
            <h2 style="font-size: 22px; font-weight: 700; color: var(--text-dark);">Daftar Artikel Konten</h2>
            <p style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">
                @if(auth()->user()->hasRole('admin'))
                    Melihat dan menyetujui seluruh artikel yang dipublikasi penulis.
                @else
                    Kelola artikel Anda yang diterbitkan di Go Qur'an.
                @endif
            </p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn-create-article">
            <i class="bi bi-plus-lg"></i>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>

    <!-- Quick Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background-color: rgba(31, 41, 112, 0.08); color: var(--primary-color);">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-info">
                <span class="stat-num">{{ $totalCount }}</span>
                <span class="stat-name">Total Artikel</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: rgba(245, 158, 11, 0.1); color: #d97706;">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-info">
                <span class="stat-num">{{ $pendingCount }}</span>
                <span class="stat-name">Pending Review</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: rgba(16, 185, 129, 0.1); color: #059669;">
                <i class="bi bi-check2-all"></i>
            </div>
            <div class="stat-info">
                <span class="stat-num">{{ $publishedCount }}</span>
                <span class="stat-name">Diterbitkan</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: rgba(75, 85, 99, 0.08); color: #4b5563;">
                <i class="bi bi-pencil"></i>
            </div>
            <div class="stat-info">
                <span class="stat-num">{{ $draftCount }}</span>
                <span class="stat-name">Draft</span>
            </div>
        </div>
    </div>

    <!-- Articles Table Container -->
    <div class="card-custom">
        <div class="table-container">
            <table class="custom-table" id="articles-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 80px; text-align: center;">Cover</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        @if(auth()->user()->hasRole('admin'))
                            <th>Penulis</th>
                        @endif
                        <th>Status</th>
                        <th>Tanggal Update</th>
                        <th style="text-align: center; width: 280px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script>
    $(document).ready(function() {
        $('#articles-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('articles.index') }}",
            columns: [
                { data: 'id', name: 'id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                } },
                { data: 'cover', name: 'cover', orderable: false, searchable: false, class: 'text-center' },
                { data: 'title', name: 'title' },
                { data: 'category', name: 'category', orderable: false },
                @if(auth()->user()->hasRole('admin'))
                    { data: 'author', name: 'author', orderable: false },
                @endif
                { data: 'status', name: 'status', orderable: false },
                { data: 'updated_at', name: 'updated_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center' }
            ],
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });

        // SweetAlert2 - Konfirmasi Hapus
        $(document).on('click', '.btn-confirm-delete', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const title = $(this).data('title') || 'artikel ini';
            
            Swal.fire({
                title: 'Hapus Artikel?',
                text: `Artikel "${title}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn-premium',
                    cancelButton: 'btn-premium'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // SweetAlert2 - Konfirmasi Setuju (Approve)
        $(document).on('click', '.btn-confirm-approve', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const title = $(this).data('title') || 'artikel ini';
            
            Swal.fire({
                title: 'Setujui Artikel?',
                text: `Artikel "${title}" akan diterbitkan secara publik!`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, terbitkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // SweetAlert2 - Konfirmasi Tolak (Reject)
        $(document).on('click', '.btn-confirm-reject', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const title = $(this).data('title') || 'artikel ini';
            
            Swal.fire({
                title: 'Tolak Artikel?',
                text: `Artikel "${title}" akan ditolak dan dikembalikan ke penulis!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, tolak!',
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

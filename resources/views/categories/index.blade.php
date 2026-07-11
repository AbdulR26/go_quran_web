@extends('layouts.app')

@section('title', 'Manajemen Kategori')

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
    .category-grid {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 30px;
    }

    @media (max-width: 991px) {
        .category-grid {
            grid-template-columns: 1fr;
        }
    }

    .table-container {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .custom-table th, .custom-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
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
        background-color: rgba(31, 41, 112, 0.02);
    }

    .badge-count {
        background-color: var(--primary-light);
        color: var(--primary-color);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-edit-action {
        background-color: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }

    .btn-edit-action:hover {
        background-color: #d97706;
        color: white;
    }

    .btn-delete-action {
        background-color: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }

    .btn-delete-action:hover {
        background-color: #ef4444;
        color: white;
    }

    /* Form Card styling */
    .form-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--primary-color);
        border-bottom: 2px solid var(--primary-light);
        padding-bottom: 8px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--text-dark);
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background-color: var(--bg-main);
        font-size: 14px;
        outline: none;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(31, 41, 112, 0.1);
    }

    .btn-submit {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(31, 41, 112, 0.2);
        width: 100%;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(31, 41, 112, 0.3);
    }

    .btn-cancel {
        background-color: var(--border-color);
        color: var(--text-dark);
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        width: 100%;
        margin-top: 8px;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background-color: #d1d5db;
    }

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
    .alert-danger-custom {
        background-color: rgba(239, 68, 68, 0.12);
        color: #b91c1c;
        border: 1px solid rgba(239, 68, 68, 0.2);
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
    @if(session('error'))
        <div class="alert-custom alert-danger-custom">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="category-grid">
        
        <!-- Left Side: Categories Table -->
        <div class="card-custom">
            <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">Daftar Kategori Artikel</h3>
            
            <div class="table-container">
                <table class="custom-table" id="categories-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th style="text-align: center;">Jumlah Artikel</th>
                            @if(auth()->user()->hasRole('admin'))
                                <th style="width: 150px; text-align: center;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Side: Add / Edit Form (Only for Admin) -->
        @if(auth()->user()->hasRole('admin'))
            <div style="display: flex; flex-direction: column; gap: 30px;">
                
                <!-- Add/Edit Form Card -->
                <div class="card-custom">
                    <h4 class="form-title" id="formTitle">Tambah Kategori Baru</h4>
                    
                    <form id="categoryForm" action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">
                        
                        <div class="form-group">
                            <label class="form-label" for="categoryName">Nama Kategori</label>
                            <input type="text" name="name" id="categoryName" class="form-control" placeholder="Contoh: Tafsir Qur'an" required>
                            @error('name')
                                <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="categoryDescription">Deskripsi</label>
                            <textarea name="description" id="categoryDescription" rows="4" class="form-control" placeholder="Tulis deskripsi singkat tentang kategori ini..."></textarea>
                            @error('description')
                                <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn-submit" id="btnSubmit">Simpan Kategori</button>
                        <button type="button" class="btn-cancel" id="btnCancel" style="display: none;" onclick="resetForm()">Batal Edit</button>
                    </form>
                </div>
                
            </div>
        @endif

    </div>

@endsection

@section('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script>
    $(document).ready(function() {
        $('#categories-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('categories.index') }}",
            columns: [
                { data: 'id', name: 'id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                } },
                { data: 'name', name: 'name' },
                { data: 'slug', name: 'slug', render: function(data) {
                    return '<code>' + data + '</code>';
                } },
                { data: 'description', name: 'description', defaultContent: '-' },
                { data: 'articles_count', name: 'articles_count', class: 'text-center' },
                @if(auth()->user()->hasRole('admin'))
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center' }
                @endif
            ],
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });

        // SweetAlert2 - Konfirmasi Hapus Kategori
        $(document).on('click', '.btn-confirm-delete-category', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const name = $(this).data('name') || 'kategori ini';
            
            Swal.fire({
                title: 'Hapus Kategori?',
                text: `Kategori "${name}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    function editCategory(id, name, description) {
        // Change form action to update URL
        const form = document.getElementById('categoryForm');
        form.action = `/categories/${id}`;
        
        // Change form method to PATCH
        document.getElementById('formMethod').value = 'PATCH';
        
        // Fill input values
        document.getElementById('categoryName').value = name;
        document.getElementById('categoryDescription').value = description;
        
        // Update labels & buttons
        document.getElementById('formTitle').innerText = 'Edit Kategori: ' + name;
        document.getElementById('btnSubmit').innerText = 'Perbarui Kategori';
        document.getElementById('btnCancel').style.display = 'block';
        
        // Scroll to form on mobile view
        document.getElementById('categoryForm').scrollIntoView({ behavior: 'smooth' });
    }

    function resetForm() {
        const form = document.getElementById('categoryForm');
        form.action = "{{ route('categories.store') }}";
        
        document.getElementById('formMethod').value = 'POST';
        
        document.getElementById('categoryName').value = '';
        document.getElementById('categoryDescription').value = '';
        
        document.getElementById('formTitle').innerText = 'Tambah Kategori Baru';
        document.getElementById('btnSubmit').innerText = 'Simpan Kategori';
        document.getElementById('btnCancel').style.display = 'none';
    }
</script>
@endsection

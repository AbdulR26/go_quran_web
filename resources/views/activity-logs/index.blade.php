@extends('layouts.app')

@section('title', 'Audit Log Keamanan')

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
        padding: 6px 10px;
        background-color: var(--white);
        outline: none;
        color: var(--text-dark);
        font-weight: 500;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 8px 14px;
        margin-left: 10px;
        background-color: var(--white);
        outline: none;
        width: 250px;
        transition: all 0.2s ease;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px var(--primary-light);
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
        padding: 6px 12px !important;
        border-radius: 6px !important;
        border: 1px solid transparent !important;
        font-size: 13px !important;
        font-weight: 600 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--primary-gradient) !important;
        color: white !important;
        border: 1px solid var(--primary-color) !important;
        box-shadow: 0 4px 6px rgba(31, 41, 112, 0.15);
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

    /* Core Layout & Filters */
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .filter-card {
        margin-bottom: 25px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        align-items: flex-end;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background-color: #f9fafb;
        font-size: 13.5px;
        color: var(--text-dark);
        outline: none;
        transition: all 0.2s;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        background-color: var(--white);
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    /* Select arrow custom styling */
    select.form-control {
        -webkit-appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236b7280\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>');
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px;
        padding-right: 32px;
    }

    /* Standard Table Theme Sync */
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
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }

    .custom-table tr:hover {
        background-color: rgba(31, 41, 112, 0.01);
    }

    /* Buttons */
    .btn-action-ui {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
    }

    .btn-apply {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 8px rgba(31, 41, 112, 0.2);
    }
    .btn-apply:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .btn-reset {
        background-color: var(--white);
        color: #4b5563;
        border: 1px solid var(--border-color);
    }
    .btn-reset:hover {
        background-color: #f9fafb;
    }

    /* Standard Button classes used by controllers/index views */
    .btn-action {
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-show {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }
    .btn-show:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(31, 41, 112, 0.15);
    }

    .btn-cancel {
        background-color: #f3f4f6;
        color: #4b5563;
    }
    .btn-cancel:hover {
        background-color: #e5e7eb;
        color: #1f2937;
        transform: translateY(-1px);
    }

    /* Soft Badge Styles */
    .badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid transparent;
    }
    .badge-primary { background-color: var(--primary-light); color: var(--primary-color); }
    .badge-info { background-color: #f0f9ff; color: #0284c7; border-color: #e0f2fe; }
    .badge-success { background-color: #ecfdf5; color: #059669; border-color: #a7f3d0; }
    .badge-draft { background-color: #f3f4f6; color: #4b5563; border-color: #e5e7eb; }
    .badge-warning { background-color: #fffbeb; color: #d97706; border-color: #fde68a; }
    .badge-danger { background-color: #fef2f2; color: #dc2626; border-color: #fecaca; }

    /* Modal Styling */
    .custom-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(17, 24, 39, 0.4);
        backdrop-filter: blur(4px);
        z-index: 1050;
        align-items: center;
        justify-content: center;
    }
    .modal-content-box {
        background: var(--white);
        border-radius: 14px;
        width: 90%;
        max-width: 750px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        border: 1px solid var(--border-color);
        animation: modalFadeIn 0.22s ease-out;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.97) translateY(-8px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-header-custom {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f9fafb;
    }
    .modal-body-custom {
        padding: 24px;
        max-height: 70vh;
        overflow-y: auto;
    }
    .modal-footer-custom {
        padding: 14px 24px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        background: #f9fafb;
    }

    /* Metadata details rows */
    .detail-row {
        display: flex;
        border-bottom: 1px solid var(--border-color);
        padding: 12px 0;
        font-size: 13.5px;
        align-items: center;
    }
    .detail-row:last-of-type {
        border-bottom: none;
    }
    .detail-label {
        width: 160px;
        font-weight: 700;
        color: #4b5563;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }
    .detail-val {
        color: var(--text-dark);
        font-weight: 600;
        word-break: break-all;
    }

    /* Diff and Payload Cards */
    .diff-card-item {
        background: #f9fafb;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
    }
    .diff-card-title {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 6px;
    }
    .diff-values-wrapper {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .diff-box {
        flex: 1;
        min-width: 150px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        word-break: break-all;
    }
    .diff-box-old { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; }
    .diff-box-new { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .diff-arrow { color: #9ca3af; font-size: 14px; }

    .payload-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
    }
    .payload-card-item {
        background: #f9fafb;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .payload-key {
        font-size: 10.5px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .payload-val {
        font-size: 13px;
        color: var(--text-dark);
        font-weight: 600;
        word-break: break-all;
    }

    .diff-table-classic {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 13px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        overflow: hidden;
    }
    .diff-table-classic th, .diff-table-classic td {
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }
    .diff-table-classic th {
        background-color: #f3f4f6;
        font-weight: 700;
        color: #4b5563;
    }
</style>
@endsection

@section('content')
<div class="header-actions">
    <div>
        <h1 class="page-title" style="margin: 0; font-size: 24px; font-weight: 700; color: var(--text-dark);">Audit Log Keamanan</h1>
        <p style="margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted);">Pantau dan telusuri jejak log aktivitas pengguna, login, serta riwayat perubahan data secara terperinci.</p>
    </div>
</div>

<!-- Filters Card (Synchronized with layout) -->
<div class="card-custom filter-card">
    <div class="filter-grid">
        <div class="form-group">
            <label class="form-label">Pengguna</label>
            <select id="filter-user" class="form-control">
                <option value="">Semua Pengguna</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Saluran (Channel)</label>
            <select id="filter-channel" class="form-control">
                <option value="">Semua Saluran</option>
                <option value="web">WEB</option>
                <option value="api">API</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Tipe Aksi</label>
            <select id="filter-action" class="form-control">
                <option value="">Semua Aksi</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}">{{ str_replace('_', ' ', strtoupper($action)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" id="filter-start-date" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" id="filter-end-date" class="form-control">
        </div>
        <div style="display:flex; gap:10px;">
            <button type="button" class="btn-action-ui btn-apply" id="btn-apply-filters"><i class="bi bi-funnel-fill"></i> Filter</button>
            <button type="button" class="btn-action-ui btn-reset" id="btn-reset-filters"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
        </div>
    </div>
</div>

<!-- Table inside Card Custom (Consistent with Articles & Categories) -->
<div class="card-custom">
    <div class="table-container">
        <table id="logs-table" class="display responsive nowrap custom-table" style="width:100%">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Saluran</th>
                    <th>Tipe Aksi</th>
                    <th>Deskripsi Aktivitas</th>
                    <th>Waktu Log</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Log Detail Modal -->
<div class="custom-modal" id="log-detail-modal">
    <div class="modal-content-box">
        <div class="modal-header-custom">
            <h4 style="margin:0; font-weight:700; color:var(--primary-color); display:flex; align-items:center; gap:8px;">
                <i class="bi bi-shield-lock-fill"></i> Detail Log Aktivitas
            </h4>
            <button type="button" class="btn-close" id="btn-close-modal-top" style="background:transparent; border:none; font-size:20px; cursor:pointer; color:#9ca3af; display:flex; align-items:center;" title="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body-custom">
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-chat-left-text"></i> Aktivitas</div>
                <div class="detail-val" id="modal-desc" style="color: var(--primary-color);">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-tag"></i> Tipe Aksi</div>
                <div class="detail-val" id="modal-action">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-link-45deg"></i> HTTP Method / URL</div>
                <div class="detail-val" style="display:flex; align-items:center; gap:6px;">
                    <span id="modal-method" class="badge-status" style="font-size:10px; padding:2px 6px; line-height:1.2;">-</span>
                    <span id="modal-url" style="font-family: monospace; font-weight:600; color:#4b5563; font-size:12.5px;">-</span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-clock"></i> Waktu</div>
                <div class="detail-val" id="modal-time">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-geo-alt"></i> IP Address</div>
                <div class="detail-val" id="modal-ip">0.0.0.0</div>
            </div>
            <div class="detail-row" style="border-bottom:none; margin-bottom:15px;">
                <div class="detail-label"><i class="bi bi-laptop"></i> User Agent</div>
                <div class="detail-val" style="display:flex; align-items:center; flex-wrap:wrap; gap:8px; width: 100%;">
                    <span id="modal-ua-summary" style="font-weight:700; color:var(--text-dark);">-</span>
                    <button type="button" class="btn-action btn-show" style="padding:4px 10px; border-radius:6px; font-size:11px;" onclick="$('#modal-ua-raw-container').toggle()"><i class="bi bi-eye"></i> Raw UA</button>
                    <div id="modal-ua-raw-container" style="display:none; width:100%; margin-top:8px; background:#f9fafb; padding:10px; border-radius:8px; font-size:11px; color:#6b7280; font-family:monospace; border:1px solid var(--border-color); word-break:break-all; line-height:1.4;">
                        <span id="modal-ua-raw">-</span>
                    </div>
                </div>
            </div>
            
            <div id="modal-properties-container" style="margin-top:15px; border-top: 1px solid var(--border-color); padding-top:20px;">
                <!-- Dynamic comparison cards or JSON rendered here -->
            </div>
        </div>
        <div class="modal-footer-custom">
            <button type="button" class="btn-action btn-cancel" id="btn-close-modal">Tutup</button>
        </div>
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
        var table = $('#logs-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('activity-logs.index') }}",
                data: function (d) {
                    d.user_id = $('#filter-user').val();
                    d.channel = $('#filter-channel').val();
                    d.action = $('#filter-action').val();
                    d.start_date = $('#filter-start-date').val();
                    d.end_date = $('#filter-end-date').val();
                }
            },
            columns: [
                { data: 'user', name: 'user' },
                { data: 'channel', name: 'channel' },
                { data: 'action', name: 'action' },
                { data: 'description', name: 'description' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action_btn', name: 'action_btn', orderable: false, searchable: false, className: 'text-center' }
            ],
            order: [[4, 'desc']], // Urutkan default berdasarkan created_at desc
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

        // Trigger filters
        $('#btn-apply-filters').click(function() {
            table.draw();
        });

        // Reset filters
        $('#btn-reset-filters').click(function() {
            $('#filter-user').val('');
            $('#filter-channel').val('');
            $('#filter-action').val('');
            $('#filter-start-date').val('');
            $('#filter-end-date').val('');
            table.draw();
        });

        // View detail log click handler
        $(document).on('click', '.btn-view-log-details', function() {
            const desc = $(this).data('desc');
            const action = $(this).data('action');
            const time = $(this).data('time');
            const ip = $(this).data('ip');
            const ua = $(this).data('ua');
            const url = $(this).data('url');
            const method = $(this).data('method');
            const propertiesBase64 = $(this).attr('data-properties');
            
            let properties = {};
            try {
                properties = propertiesBase64 ? JSON.parse(atob(propertiesBase64)) : {};
            } catch (err) {
                console.error("Failed to decode base64 properties", err);
            }

            $('#modal-desc').text(desc);
            $('#modal-action').text(action.toUpperCase().replace('_', ' '));
            $('#modal-time').text(time);
            $('#modal-ip').text(ip || '-');
            $('#modal-ua-raw').text(ua || '-');
            $('#modal-url').text(url || '-');
            
            // Hide raw UA container on open
            $('#modal-ua-raw-container').hide();

            // Parse User Agent
            let parsedUa = ua || '-';
            if (ua) {
                let os = 'Unknown OS';
                let browser = 'Unknown Browser';
                
                if (ua.indexOf('Windows') !== -1) os = 'Windows';
                else if (ua.indexOf('Macintosh') !== -1) os = 'macOS';
                else if (ua.indexOf('Linux') !== -1) os = 'Linux';
                else if (ua.indexOf('Android') !== -1) os = 'Android';
                else if (ua.indexOf('iPhone') !== -1 || ua.indexOf('iPad') !== -1) os = 'iOS';
                
                if (ua.indexOf('Chrome') !== -1) browser = 'Google Chrome';
                else if (ua.indexOf('Safari') !== -1 && ua.indexOf('Chrome') === -1) browser = 'Apple Safari';
                else if (ua.indexOf('Firefox') !== -1) browser = 'Mozilla Firefox';
                else if (ua.indexOf('Edge') !== -1) browser = 'Microsoft Edge';
                
                parsedUa = `${browser} (${os})`;
            }
            $('#modal-ua-summary').text(parsedUa);

            // Method badge styling
            const methodEl = $('#modal-method');
            methodEl.text((method || 'GET').toUpperCase());
            methodEl.removeClass().addClass('badge-status'); // reset class
            const m = (method || '').toUpperCase();
            if (m === 'POST' || m === 'CREATE') {
                methodEl.addClass('badge-success');
            } else if (m === 'PUT' || m === 'PATCH' || m === 'UPDATE') {
                methodEl.addClass('badge-warning');
            } else if (m === 'DELETE') {
                methodEl.addClass('badge-danger');
            } else {
                methodEl.addClass('badge-primary');
            }

            // Format properties into premium layout cards
            const container = document.getElementById('modal-properties-container');
            container.innerHTML = '';

            // 1. Database Model Changes (Card based)
            if (properties && properties.old && properties.new) {
                let diffHtml = `
                    <h6 style="font-weight:700; color:#4b5563; margin-bottom:12px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;"><i class="bi bi-shuffle" style="color:var(--primary-color);"></i> Perubahan Kolom Database:</h6>
                    <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:20px;">
                `;

                Object.keys(properties.new).forEach(key => {
                    const oldVal = properties.old[key] !== null ? properties.old[key] : 'kosong';
                    const newVal = properties.new[key] !== null ? properties.new[key] : 'kosong';
                    
                    diffHtml += `
                        <div class="diff-card-item">
                            <div class="diff-card-title">${key}</div>
                            <div class="diff-values-wrapper">
                                <div class="diff-box diff-box-old">
                                    <span style="font-size:9px; font-weight:700; display:block; opacity:0.7; text-transform:uppercase; margin-bottom:2px;">Sebelumnya</span>
                                    ${typeof oldVal === 'object' ? JSON.stringify(oldVal) : oldVal}
                                </div>
                                <div class="diff-arrow"><i class="bi bi-arrow-right"></i></div>
                                <div class="diff-box diff-box-new">
                                    <span style="font-size:9px; font-weight:700; display:block; opacity:0.7; text-transform:uppercase; margin-bottom:2px;">Sesudahnya</span>
                                    ${typeof newVal === 'object' ? JSON.stringify(newVal) : newVal}
                                </div>
                            </div>
                        </div>
                    `;
                });

                diffHtml += '</div>';
                container.innerHTML += diffHtml;
            }

            // 2. Request Payload (Card grid layout)
            if (properties && properties.request_payload && Object.keys(properties.request_payload).length > 0) {
                let payloadHtml = `
                    <h6 style="font-weight:700; color:#4b5563; margin-top:15px; margin-bottom:12px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;"><i class="bi bi-box-arrow-in-right" style="color:var(--primary-color);"></i> Form Request Payload (Input):</h6>
                    <div class="payload-grid" style="margin-bottom:20px;">
                `;

                Object.keys(properties.request_payload).forEach(key => {
                    const val = properties.request_payload[key];
                    let valStr = '';
                    if (typeof val === 'object') {
                        valStr = '<pre style="margin:0; font-size:11px; background:#fff; padding:8px; border-radius:6px; border:1px solid var(--border-color); max-height:100px; overflow-y:auto; font-family:monospace;">' + JSON.stringify(val, null, 2) + '</pre>';
                    } else {
                        valStr = val !== null ? val : 'kosong';
                    }

                    payloadHtml += `
                        <div class="payload-card-item">
                            <span class="payload-key">${key}</span>
                            <span class="payload-val">${valStr}</span>
                        </div>
                    `;
                });

                payloadHtml += '</div>';
                container.innerHTML += payloadHtml;
            }

            // 3. Fallback: General metadata
            const hasCustomKeys = properties && Object.keys(properties).filter(k => k !== 'old' && k !== 'new' && k !== 'request_payload').length > 0;
            if (properties && !properties.old && !properties.request_payload && hasCustomKeys) {
                let tableHtml = `
                    <h6 style="font-weight:700; color:#4b5563; margin-bottom:12px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;"><i class="bi bi-info-circle" style="color:var(--primary-color);"></i> Rincian Informasi Log:</h6>
                    <table class="diff-table-classic">
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                Object.keys(properties).forEach(key => {
                    if (key === 'old' || key === 'new' || key === 'request_payload') return;
                    const val = properties[key];
                    tableHtml += `
                        <tr>
                            <td style="font-weight:700;">${key}</td>
                            <td>${typeof val === 'object' ? JSON.stringify(val) : val}</td>
                        </tr>
                    `;
                });

                tableHtml += '</tbody></table>';
                container.innerHTML += tableHtml;
            }

            // 4. Empty state
            if (container.innerHTML === '') {
                container.innerHTML = '<p class="text-muted" style="font-style:italic; font-size:13px;">Tidak ada rincian data perubahan untuk aktivitas ini.</p>';
            }

            // Open Modal
            $('#log-detail-modal').css('display', 'flex');
        });

        // Close Modal handlers
        $('#btn-close-modal, #btn-close-modal-top').click(function() {
            $('#log-detail-modal').hide();
        });

        // Close Modal on clicking backdrop
        $('#log-detail-modal').click(function(e) {
            if (e.target === this) {
                $(this).hide();
            }
        });
    });
</script>
@endsection

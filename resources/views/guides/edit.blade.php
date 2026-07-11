@extends('layouts.app')

@section('title', 'Edit Panduan: ' . $guide->title)

@section('styles')
<!-- Summernote Lite CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<style>
    .form-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 991px) {
        .form-container {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-control {
        width: 100%;
        padding: 12px 18px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background-color: #f8fafc;
        font-size: 14.5px;
        color: var(--text-dark);
        outline: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #6366f1;
        background-color: white;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
    }

    .form-textarea {
        resize: vertical;
        min-height: 110px;
    }

    /* Summernote Custom Styling */
    .note-editor.note-frame {
        border: 1px solid var(--border-color) !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        background-color: var(--white) !important;
        box-shadow: none !important;
    }
    .note-toolbar {
        background-color: #f8fafc !important;
        border-bottom: 1px solid var(--border-color) !important;
        padding: 8px 12px !important;
    }
    .note-editable {
        background-color: var(--white) !important;
        color: var(--text-dark) !important;
        font-family: 'Outfit', sans-serif !important;
        font-size: 14.5px !important;
    }

    /* Premium iOS Capsules Tabs System */
    .tab-nav {
        display: inline-flex;
        background: #f1f5f9;
        padding: 6px;
        border-radius: 14px;
        margin-bottom: 30px;
        gap: 6px;
        border: 1px solid #e2e8f0;
    }

    .tab-btn {
        background: transparent;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tab-btn:hover {
        color: #4f46e5;
    }

    .tab-btn.active {
        background: var(--white);
        color: #4f46e5;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .tab-content {
        display: none;
        animation: fadeIn 0.25s ease-out;
    }

    .tab-content.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Thumbnail upload */
    .upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        background-color: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .upload-box:hover {
        border-color: #6366f1;
        background-color: #f5f3ff;
    }

    .btn-generate-ai {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, #a855f7 0%, #6366f1 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 12px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.25);
    }

    .btn-generate-ai:hover {
        opacity: 0.95;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
    }

    .btn-generate-ai:disabled {
        background: #cbd5e1 !important;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .upload-icon {
        font-size: 32px;
        color: #6366f1;
        margin-bottom: 8px;
        display: block;
    }

    .upload-text {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
    }

    .upload-hint {
        font-size: 11px;
        color: #64748b;
        margin-top: 6px;
        display: block;
    }

    .file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .preview-container {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        margin-top: 10px;
        display: none;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
        border: 2px solid white;
    }

    .preview-img {
        width: 100%;
        height: auto;
        display: block;
        max-height: 250px;
        object-fit: cover;
    }

    .preview-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .preview-remove:hover {
        background-color: rgb(239, 68, 68);
        transform: scale(1.1);
    }

    /* Step Cards Premium Accent */
    .step-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-left: 5px solid #6366f1; /* Accent Line */
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        position: relative;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }

    .step-card:hover {
        box-shadow: 0 10px 20px -8px rgba(0,0,0,0.06);
    }

    /* Dynamic Step Border & Header Colors */
    #steps-list .step-card:nth-child(5n+1) { border-left-color: #6366f1; }
    #steps-list .step-card:nth-child(5n+1) h5 { color: #6366f1 !important; }

    #steps-list .step-card:nth-child(5n+2) { border-left-color: #10b981; }
    #steps-list .step-card:nth-child(5n+2) h5 { color: #10b981 !important; }

    #steps-list .step-card:nth-child(5n+3) { border-left-color: #f59e0b; }
    #steps-list .step-card:nth-child(5n+3) h5 { color: #f59e0b !important; }

    #steps-list .step-card:nth-child(5n+4) { border-left-color: #ec4899; }
    #steps-list .step-card:nth-child(5n+4) h5 { color: #ec4899 !important; }

    #steps-list .step-card:nth-child(5n) { border-left-color: #06b6d4; }
    #steps-list .step-card:nth-child(5n) h5 { color: #06b6d4 !important; }

    .drag-handle {
        cursor: move;
        font-size: 22px;
        color: #94a3b8;
        transition: color 0.2s ease;
    }

    .drag-handle:hover {
        color: #6366f1;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    
    .btn-delete { background-color: #fef2f2; color: #dc2626; border-color: #fee2e2; }
    .btn-delete:hover { background-color: #fee2e2; }

    .btn-create {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
    }
    
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.35);
    }

    .btn-cancel {
        background-color: var(--white);
        color: #475569;
        border: 1px solid var(--border-color);
    }

    .btn-cancel:hover {
        background-color: #f8fafc;
        color: var(--text-dark);
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 30px;">
    <h1 class="page-title" style="margin: 0; font-size: 26px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px;">Edit Panduan Ibadah</h1>
    <p style="margin: 6px 0 0 0; font-size: 14px; color: var(--text-muted); font-weight: 500;">Ubah materi panduan ibadah serta langkah-langkah detail secara terstruktur.</p>
</div>

<form action="{{ route('guides.update', $guide->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="form-container">
        <!-- Main Form (Left) -->
        <div class="card" style="background: var(--white); border: 1px solid var(--border-color); border-radius: 20px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);">
            <!-- Tab Navigation -->
            <div class="tab-nav">
                <button type="button" class="tab-btn active" onclick="switchTab('general-info')">
                    <i class="bi bi-info-circle-fill"></i> 1. Informasi Umum
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('guide-steps')">
                    <i class="bi bi-list-ol"></i> 2. Langkah Panduan
                </button>
            </div>

            <!-- Tab 1: General Info -->
            <div id="general-info" class="tab-content active">
                <div class="form-group">
                    <label for="guideTitle" class="form-label">Judul Panduan</label>
                    <input type="text" name="title" id="guideTitle" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $guide->title) }}" placeholder="Contoh: Tata Cara Sholat Maghrib" required>
                    @error('title')
                        <span style="color: var(--danger-color); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div class="form-group">
                        <label for="guideType" class="form-label">Tipe Ibadah</label>
                        <select name="type" id="guideType" class="form-control" required style="-webkit-appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                            <option value="prayer" {{ old('type', $guide->type) == 'prayer' ? 'selected' : '' }}>Sholat</option>
                            <option value="wudhu" {{ old('type', $guide->type) == 'wudhu' ? 'selected' : '' }}>Wudhu</option>
                            <option value="supplication" {{ old('type', $guide->type) == 'supplication' ? 'selected' : '' }}>Doa</option>
                            <option value="dzikir" {{ old('type', $guide->type) == 'dzikir' ? 'selected' : '' }}>Dzikir</option>
                            <option value="tayamum" {{ old('type', $guide->type) == 'tayamum' ? 'selected' : '' }}>Tayamum</option>
                            <option value="mandi_wajib" {{ old('type', $guide->type) == 'mandi_wajib' ? 'selected' : '' }}>Mandi Wajib</option>
                            <option value="haji" {{ old('type', $guide->type) == 'haji' ? 'selected' : '' }}>Haji</option>
                            <option value="umrah" {{ old('type', $guide->type) == 'umrah' ? 'selected' : '' }}>Umrah</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="guideCategory" class="form-label">Kategori</label>
                        <input type="text" name="category" id="guideCategory" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $guide->category) }}" placeholder="Contoh: Wajib, Sunnah, Harian" required>
                        @error('category')
                            <span style="color: var(--danger-color); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                    <div class="form-group">
                        <label for="difficulty" class="form-label">Kesulitan</label>
                        <select name="difficulty" id="difficulty" class="form-control" style="-webkit-appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                            <option value="mudah" {{ old('difficulty', $guide->difficulty) == 'mudah' ? 'selected' : '' }}>Mudah</option>
                            <option value="sedang" {{ old('difficulty', $guide->difficulty) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="sulit" {{ old('difficulty', $guide->difficulty) == 'sulit' ? 'selected' : '' }}>Sulit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="estimatedTime" class="form-label">Estimasi Waktu (Menit)</label>
                        <input type="number" name="estimated_time" id="estimatedTime" class="form-control" value="{{ old('estimated_time', $guide->estimated_time) }}" placeholder="Contoh: 10" min="1">
                    </div>

                    <div class="form-group">
                        <label for="sortOrder" class="form-label">No. Urut Tampil</label>
                        <input type="number" name="sort_order" id="sortOrder" class="form-control" value="{{ old('sort_order', $guide->sort_order) }}" placeholder="Contoh: 1">
                    </div>
                </div>

                <div class="form-group">
                    <label for="shortDescription" class="form-label">Ringkasan Deskripsi</label>
                    <textarea name="short_description" id="shortDescription" class="form-control form-textarea" placeholder="Ringkasan singkat mengenai panduan ini...">{{ old('short_description', $guide->short_description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" class="form-control form-textarea" style="min-height:160px;" placeholder="Tulis panduan detail atau latar belakang panduan di sini...">{{ old('description', $guide->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="benefits" class="form-label">Keutamaan / Manfaat</label>
                    <textarea name="benefits" id="benefits" class="form-control form-textarea" placeholder="Keutamaan atau pahala melakukan ibadah ini...">{{ old('benefits', $guide->benefits) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="dalil" class="form-label">Dalil (Al-Qur'an / Hadits)</label>
                    <textarea name="dalil" id="dalil" class="form-control form-textarea" placeholder="Contoh: Hadits riwayat Bukhari tentang kewajiban wudhu...">{{ old('dalil', $guide->dalil) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="source" class="form-label">Sumber Referensi Kitab</label>
                    <input type="text" name="source" id="source" class="form-control" value="{{ old('source', $guide->source) }}" placeholder="Contoh: Kitab Fathul Qorib">
                </div>
            </div>

            <!-- Tab 2: Guide Steps (Drag-and-Drop Sortable) -->
            <div id="guide-steps" class="tab-content">
                <p style="font-size:13.5px; color: var(--text-muted); margin-bottom: 20px; font-weight: 500;">
                    <i class="bi bi-info-circle" style="color:#6366f1;"></i> Tambahkan langkah secara urut. Anda dapat menyeret ikon <i class="bi bi-grip-vertical"></i> untuk mengubah susunan langkah dengan luwes.
                </p>

                <!-- Steps List Container -->
                <div id="steps-list">
                    @foreach($guide->steps as $index => $step)
                    <div class="step-card" data-index="{{ $index }}">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="drag-handle" title="Tarik untuk mengurutkan langkah"><i class="bi bi-grip-vertical"></i></div>
                                <h5 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--primary-color); text-transform:uppercase; letter-spacing:0.5px;">Langkah <span class="step-badge-number">{{ $index + 1 }}</span></h5>
                            </div>
                            <button type="button" class="btn-action btn-delete btn-remove-step" style="border:none; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700;"><i class="bi bi-trash3-fill"></i> Hapus</button>
                        </div>
                        
                        <input type="hidden" name="steps[{{ $index }}][id]" value="{{ $step->id }}">
                        <input type="hidden" name="steps[{{ $index }}][sort_order]" class="step-sort-order" value="{{ $step->sort_order }}">
                        <input type="hidden" name="steps[{{ $index }}][step_number]" class="step-number-value" value="{{ $step->step_number }}">
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 15px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Judul Langkah</label>
                                <input type="text" name="steps[{{ $index }}][title]" class="form-control" value="{{ $step->title }}" placeholder="Contoh: Niat & Takbiratul Ihram" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Estimasi Waktu (Detik)</label>
                                <input type="number" name="steps[{{ $index }}][duration]" class="form-control" value="{{ $step->duration }}" placeholder="Contoh: 10" min="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Instruksi / Penjelasan</label>
                            <textarea name="steps[{{ $index }}][description]" class="form-control form-textarea" style="min-height: 80px;" placeholder="Tulis penjelasan bagaimana melakukan gerakan/langkah ini secara runtut...">{{ $step->description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" style="text-align: right; display: block;">Lafadz Arab (Opsional)</label>
                            <textarea name="steps[{{ $index }}][arabic]" class="form-control" dir="rtl" style="font-size: 24px; font-family: 'Amiri', serif; text-align: right; background-color:#fff;" placeholder="اللهُ أَكْبَرُ">{{ $step->arabic }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Bacaan Latin (Opsional)</label>
                            <input type="text" name="steps[{{ $index }}][latin]" class="form-control" value="{{ $step->latin }}" placeholder="Contoh: Allahu Akbar">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Terjemahan Lafadz (Opsional)</label>
                            <textarea name="steps[{{ $index }}][translation]" class="form-control" style="min-height: 60px;" placeholder="Contoh: Allah Maha Besar">{{ $step->translation }}</textarea>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Aset Media Langkah (Gambar/Suara/Video)</label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                                <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                                    <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Unggah Gambar:</span>
                                    <input type="file" name="steps[{{ $index }}][image]" class="form-control" accept="image/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                                    @if($step->hasMedia('step_image'))
                                        <div style="margin-top:8px; display:flex; align-items:center; gap:6px;">
                                            <a href="{{ $step->getFirstMediaUrl('step_image') }}" target="_blank" style="font-size:11px; color:#6366f1; text-decoration:none; font-weight:700;"><i class="bi bi-file-earmark-image"></i> Lihat Gambar Saat Ini</a>
                                        </div>
                                    @endif
                                </div>
                                <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                                    <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Audio Tuntunan (MP3):</span>
                                    <input type="file" name="steps[{{ $index }}][audio]" class="form-control" accept="audio/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                                    @if($step->hasMedia('step_audio'))
                                        <div style="margin-top:8px;">
                                            <audio src="{{ $step->getFirstMediaUrl('step_audio') }}" controls style="height:25px; width:180px;"></audio>
                                        </div>
                                    @endif
                                </div>
                                <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                                    <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Video Gerakan (MP4):</span>
                                    <input type="file" name="steps[{{ $index }}][video]" class="form-control" accept="video/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                                    @if($step->hasMedia('step_video'))
                                        <div style="margin-top:8px; display:flex; align-items:center; gap:6px;">
                                            <a href="{{ $step->getFirstMediaUrl('step_video') }}" target="_blank" style="font-size:11px; color:#6366f1; text-decoration:none; font-weight:700;"><i class="bi bi-file-earmark-play"></i> Lihat Video Saat Ini</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Add Step Trigger -->
                <button type="button" class="btn-action btn-cancel" id="btn-add-step" style="width:100%; border-style:dashed; border-width:2px; display:flex; align-items:center; justify-content:center; gap:8px; padding:16px; border-radius:14px; font-size:14px; background:#f8fafc; border-color:#cbd5e1; font-weight:700; transition:all 0.2s;">
                    <i class="bi bi-plus-circle-fill" style="font-size:18px; color:#6366f1;"></i> Tambah Langkah Baru
                </button>
            </div>
            
            <!-- Submit Bar -->
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:35px; border-top:1px solid var(--border-color); padding-top:20px;">
                <a href="{{ route('guides.index') }}" class="btn-action btn-cancel">Batal</a>
                <button type="submit" class="btn-action btn-create">Simpan Perubahan</button>
            </div>
        </div>

        <!-- Sidebar / Thumbnail Card (Right) -->
        <div class="sidebar-panel" style="display: flex; flex-direction: column; gap: 30px;">
            <div class="card" style="background: var(--white); border: 1px solid var(--border-color); border-radius: 20px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);">
                <h3 style="font-size: 15px; font-weight: 800; color: var(--text-dark); margin: 0 0 20px 0; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px; text-transform:uppercase; letter-spacing:0.5px;">Pengaturan & Aset</h3>

                <!-- Status Select -->
                <div class="form-group">
                    <label for="guideStatus" class="form-label">Status Terbit</label>
                    <select name="status" id="guideStatus" class="form-control" required style="-webkit-appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><polyline points=\'6 9 12 15 18 9\'></polyline></svg>'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                        <option value="draft" {{ old('status', $guide->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $guide->status) == 'published' ? 'selected' : '' }}>Published (Publik)</option>
                    </select>
                </div>

                <!-- Featured Switch -->
                <div class="form-group" style="display:flex; align-items:center; justify-content:between; border: 1px solid var(--border-color); padding: 16px; border-radius:14px; background:#f8fafc; justify-content: space-between;">
                    <div>
                        <span style="font-size:13px; font-weight:700; color:var(--text-dark); display:block;">Pilihan Utama</span>
                        <span style="font-size:11px; color:var(--text-muted); font-weight: 500;">Tampilkan di beranda depan</span>
                    </div>
                    <div class="form-check form-switch" style="margin: 0; padding: 0;">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" style="width: 40px; height: 20px; cursor:pointer;" {{ old('is_featured', $guide->is_featured) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- Thumbnail Upload -->
                <div class="form-group" style="margin-bottom:0; margin-top:20px;">
                    <label class="form-label">Cover / Thumbnail Panduan</label>
                    
                    @php
                        $thumbUrl = $guide->hasMedia('thumbnail') ? $guide->getFirstMediaUrl('thumbnail') : null;
                    @endphp

                    <div class="upload-box" id="thumbnail-upload-box" style="{{ $thumbUrl ? 'display:none;' : '' }}">
                        <input type="file" name="image" id="thumbnail-file" class="file-input" accept="image/*">
                        <i class="bi bi-cloud-arrow-up-fill upload-icon"></i>
                        <span class="upload-text">Klik atau seret file ke sini</span>
                        <span class="upload-hint">Format: JPG, PNG (Maks 1.5MB)</span>
                    </div>

                    <!-- Input Hidden untuk tampung ID Media AI -->
                    <input type="hidden" name="image_ai" id="image_ai">

                    <!-- Preview box -->
                    <div class="preview-container" id="thumbnail-preview-box" style="{{ $thumbUrl ? 'display:block;' : '' }}">
                        <img src="{{ $thumbUrl ?: '' }}" alt="Preview" class="preview-img" id="thumbnail-preview-img">
                        <button type="button" class="preview-remove" id="btn-remove-thumbnail" title="Hapus Gambar"><i class="bi bi-x"></i></button>
                    </div>

                    <!-- Generate AI button -->
                    <button type="button" class="btn-generate-ai" id="btn-generate-ai-cover">
                        <i class="bi bi-stars"></i> Generate AI Cover
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<!-- jQuery & SweetAlert2 -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Summernote Lite JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- Sortable.js for Drag-and-Drop Step ordering -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    // Tab switching logic
    function switchTab(tabId) {
        $('.tab-btn').removeClass('active');
        $('.tab-content').removeClass('active');
        
        $(`.tab-btn[onclick="switchTab('${tabId}')"]`).addClass('active');
        $('#' + tabId).addClass('active');
    }

    // Preview File cover thumbnail
    $('#thumbnail-file').change(function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#thumbnail-preview-img').attr('src', e.target.result);
                $('#thumbnail-upload-box').hide();
                $('#thumbnail-preview-box').show();
                $('#image_ai').val(''); // Hapus data AI jika unggah manual
            }
            reader.readAsDataURL(file);
        }
    });

    // Remove file cover preview
    $('#btn-remove-thumbnail').click(function() {
        $('#thumbnail-file').val('');
        $('#image_ai').val('');
        $('#thumbnail-preview-img').attr('src', '');
        $('#thumbnail-preview-box').hide();
        $('#thumbnail-upload-box').show();
    });

    // Trigger AI Imagen generation for Guide Thumbnail
    $('#btn-generate-ai-cover').click(function() {
        const title = $('#guideTitle').val();
        if (!title) {
            Swal.fire({
                icon: 'warning',
                title: 'Judul Kosong',
                text: 'Silakan isi judul panduan terlebih dahulu sebelum membuat cover AI.'
            });
            return;
        }

        const button = $(this);
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 1rem; height: 1rem; border-width: 0.15em; margin-right: 6px;"></span> Menghubungi AI...');

        $.ajax({
            url: "{{ route('media.generate-ai') }}",
            type: 'POST',
            data: {
                title: title,
                type: 'cover', // cover menggunakan rasio 1:1
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#thumbnail-preview-img').attr('src', response.data.url);
                    $('#image_ai').val(response.data.media_id);
                    $('#thumbnail-file').val(''); // hapus value file upload manual jika ada

                    $('#thumbnail-upload-box').hide();
                    $('#thumbnail-preview-box').show();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Cover panduan berhasil dibuat oleh AI.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem saat memanggil AI.'
                });
            },
            complete: function() {
                button.prop('disabled', false).html('<i class="bi bi-stars"></i> Generate AI Cover');
            }
        });
    });

    // --- Dynamic Steps Script ---
    let stepIndex = {{ count($guide->steps) }};

    function addStepCard() {
        const container = document.getElementById('steps-list');
        const cardHtml = `
            <div class="step-card" data-index="${stepIndex}">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="drag-handle" title="Tarik untuk mengurutkan langkah"><i class="bi bi-grip-vertical"></i></div>
                        <h5 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--primary-color); text-transform:uppercase; letter-spacing:0.5px;">Langkah <span class="step-badge-number"></span></h5>
                    </div>
                    <button type="button" class="btn-action btn-delete btn-remove-step" style="border:none; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700;"><i class="bi bi-trash3-fill"></i> Hapus</button>
                </div>
                
                <input type="hidden" name="steps[${stepIndex}][sort_order]" class="step-sort-order" value="${stepIndex + 1}">
                <input type="hidden" name="steps[${stepIndex}][step_number]" class="step-number-value" value="${stepIndex + 1}">
                
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 15px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Judul Langkah</label>
                        <input type="text" name="steps[${stepIndex}][title]" class="form-control" placeholder="Contoh: Niat & Takbiratul Ihram" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Estimasi Waktu (Detik)</label>
                        <input type="number" name="steps[${stepIndex}][duration]" class="form-control" placeholder="Contoh: 10" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Instruksi / Penjelasan</label>
                    <textarea name="steps[${stepIndex}][description]" class="form-control form-textarea" style="min-height: 80px;" placeholder="Tulis penjelasan bagaimana melakukan gerakan/langkah ini secara runtut..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" style="text-align: right; display: block;">Lafadz Arab (Opsional)</label>
                    <textarea name="steps[${stepIndex}][arabic]" class="form-control" dir="rtl" style="font-size: 24px; font-family: 'Amiri', serif; text-align: right; background-color:#fff;" placeholder="اللهُ أَكْبَرُ"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Bacaan Latin (Opsional)</label>
                    <input type="text" name="steps[${stepIndex}][latin]" class="form-control" placeholder="Contoh: Allahu Akbar">
                </div>

                <div class="form-group">
                    <label class="form-label">Terjemahan Lafadz (Opsional)</label>
                    <textarea name="steps[${stepIndex}][translation]" class="form-control" style="min-height: 60px;" placeholder="Contoh: Allah Maha Besar"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Aset Media Langkah (Gambar/Suara/Video)</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                            <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Unggah Gambar:</span>
                            <input type="file" name="steps[${stepIndex}][image]" class="form-control" accept="image/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                        </div>
                        <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                            <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Audio Tuntunan (MP3):</span>
                            <input type="file" name="steps[${stepIndex}][audio]" class="form-control" accept="audio/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                        </div>
                        <div style="background:#fafafa; border:1px solid #e2e8f0; padding:12px; border-radius:10px;">
                            <span style="font-size: 11px; font-weight:700; color:#475569; margin-bottom:6px; display:block; text-transform:uppercase;">Video Gerakan (MP4):</span>
                            <input type="file" name="steps[${stepIndex}][video]" class="form-control" accept="video/*" style="font-size:12px; padding:6px 12px; background:#fff;">
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', cardHtml);
        stepIndex++;
        updateStepNumbers();
    }

    function updateStepNumbers() {
        const cards = document.querySelectorAll('#steps-list .step-card');
        cards.forEach((card, i) => {
            card.querySelector('.step-badge-number').innerText = (i + 1);
            card.querySelector('.step-sort-order').value = (i + 1);
            card.querySelector('.step-number-value').value = (i + 1);
        });
    }

    // Add step button trigger
    $('#btn-add-step').click(function() {
        addStepCard();
    });

    // Remove step button trigger
    $(document).on('click', '.btn-remove-step', function() {
        $(this).closest('.step-card').remove();
        updateStepNumbers();
    });

    // Initialize SortableJS drag-and-drop
    const stepsListEl = document.getElementById('steps-list');
    new Sortable(stepsListEl, {
        handle: '.drag-handle',
        animation: 180,
        ghostClass: 'sortable-ghost',
        onEnd: function() {
            updateStepNumbers();
        }
    });

    // Initialize steps numbers on page load
    $(document).ready(function() {
        updateStepNumbers();
        if ($('#steps-list .step-card').length === 0) {
            addStepCard();
        }

        // Initialize Summernote Lite (MS Word-like)
        const summernoteConfig = {
            tabsize: 2,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        };

        $('#shortDescription').summernote(Object.assign({}, summernoteConfig, { height: 120 }));
        $('#description').summernote(Object.assign({}, summernoteConfig, { height: 280 }));
        $('#benefits').summernote(Object.assign({}, summernoteConfig, { height: 160 }));
        $('#dalil').summernote(Object.assign({}, summernoteConfig, { height: 160 }));

        // Switch to the correct tab if validation fails on form submit
        $('form').on('submit', function(e) {
            if (!this.checkValidity()) {
                const invalidElement = $(this).find(':invalid').first();
                if (invalidElement.length > 0) {
                    const tabContent = invalidElement.closest('.tab-content');
                    if (tabContent.length > 0) {
                        const tabId = tabContent.attr('id');
                        switchTab(tabId);
                    }
                }
            }
        });
    });
</script>
@endsection

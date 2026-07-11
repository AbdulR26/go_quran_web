@extends('layouts.app')

@section('title', $guide->title)

@section('styles')
<style>
    .guide-wrapper {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 30px;
        padding-bottom: 50px;
    }

    .btn-back-detail {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        align-self: flex-start;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    .btn-back-detail:hover {
        background-color: #f8fafc;
        transform: translateX(-3px);
    }

    /* Info Badges & Header */
    .badge-pill {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
    }

    .badge-primary { background-color: rgba(99, 102, 241, 0.1); color: rgb(99, 102, 241); border-color: rgba(99, 102, 241, 0.2); }
    .badge-success { background-color: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .badge-warning { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }
    .badge-danger { background-color: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .badge-info { background-color: #f0f9ff; color: #0284c7; border-color: #e0f2fe; }

    /* Layout grid */
    .guide-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 991px) {
        .guide-grid {
            grid-template-columns: 1fr;
        }
    }

    .card-panel {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
    }

    /* Steps timeline style */
    .steps-timeline {
        display: flex;
        flex-direction: column;
        gap: 28px;
        margin-top: 24px;
        position: relative;
    }

    .steps-timeline::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 21px;
        bottom: 20px;
        width: 3px;
        background: #e2e8f0;
        border-radius: 4px;
    }

    .step-item {
        display: flex;
        gap: 24px;
        position: relative;
    }

    .step-number-node {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 16px;
        flex-shrink: 0;
        z-index: 2;
        border: 3px solid white;
    }

    .step-content-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 24px;
        flex-grow: 1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .step-content-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }

    /* Arabic rendering style */
    @import url('https://fonts.googleapis.com/css2?family=Amiri&family=Scheherazade+New&display=swap');
    .arabic-text {
        font-family: 'Amiri', serif;
        font-size: 28px;
        line-height: 1.8;
        text-align: right;
        direction: rtl;
        color: #0f172a;
        margin: 18px 0;
        padding: 14px 20px;
        background-color: #f8fafc;
        border-radius: 12px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.01);
        border-right: 5px solid transparent;
    }

    /* Dynamic Steps Timeline Coloring */
    /* Step 1, 6, 11 - Indigo */
    .step-item:nth-child(5n+1) .step-number-node {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
    .step-item:nth-child(5n+1) h4 { color: #6366f1 !important; }
    .step-item:nth-child(5n+1) .arabic-text { border-right-color: #6366f1; }

    /* Step 2, 7, 12 - Emerald */
    .step-item:nth-child(5n+2) .step-number-node {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .step-item:nth-child(5n+2) h4 { color: #10b981 !important; }
    .step-item:nth-child(5n+2) .arabic-text { border-right-color: #10b981; }

    /* Step 3, 8, 13 - Amber */
    .step-item:nth-child(5n+3) .step-number-node {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    .step-item:nth-child(5n+3) h4 { color: #f59e0b !important; }
    .step-item:nth-child(5n+3) .arabic-text { border-right-color: #f59e0b; }

    /* Step 4, 9, 14 - Rose */
    .step-item:nth-child(5n+4) .step-number-node {
        background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3);
    }
    .step-item:nth-child(5n+4) h4 { color: #ec4899 !important; }
    .step-item:nth-child(5n+4) .arabic-text { border-right-color: #ec4899; }

    /* Step 5, 10, 15 - Cyan */
    .step-item:nth-child(5n) .step-number-node {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }
    .step-item:nth-child(5n) h4 { color: #06b6d4 !important; }
    .step-item:nth-child(5n) .arabic-text { border-right-color: #06b6d4; }

    .latin-text {
        font-style: italic;
        color: #1e293b;
        font-weight: 600;
        font-size: 14.5px;
        margin-bottom: 6px;
        background: #f1f5f9;
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .translation-text {
        color: var(--text-muted);
        font-size: 13.5px;
        line-height: 1.6;
        padding-left: 10px;
        border-left: 2px solid #cbd5e1;
    }

    .step-media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 20px;
        border-top: 1px solid #f1f5f9;
        padding-top: 20px;
    }

    .media-preview-container {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        background: #fafafa;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }

    .media-preview-container img {
        width: 100%;
        max-height: 180px;
        object-fit: cover;
        display: block;
        transition: all 0.3s ease;
    }
    
    .media-preview-container img:hover {
        transform: scale(1.03);
    }

    .media-preview-container video {
        width: 100%;
        max-height: 180px;
        display: block;
        background: black;
    }

    .audio-player-box {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        padding: 16px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.01);
    }

    .audio-player {
        width: 100%;
        margin-top: 8px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .btn-edit { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }
    .btn-edit:hover { background-color: #fef3c7; transform: translateY(-1px); }
</style>
@endsection

@section('content')
<div class="guide-wrapper">
    <a href="{{ route('guides.index') }}" class="btn-back-detail">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>

    <!-- Top Guide Banner/Card -->
    <div class="card-panel" style="display:flex; flex-direction:column; gap:20px; position:relative; overflow:hidden;">
        @php
            $thumbUrl = $guide->hasMedia('thumbnail') ? $guide->getFirstMediaUrl('thumbnail') : null;
        @endphp
        
        <div style="display:flex; gap:30px; align-items:center; flex-wrap:wrap;">
            @if($thumbUrl)
                <img src="{{ $thumbUrl }}" alt="Thumbnail" style="width:130px; height:130px; border-radius:18px; object-fit:cover; box-shadow:0 8px 16px rgba(0,0,0,0.06); border:3px solid white;">
            @else
                <div style="width:130px; height:130px; border-radius:18px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:36px; color:var(--text-muted); box-shadow:0 8px 16px rgba(0,0,0,0.04); border:3px solid white;">
                    <i class="bi bi-book-half"></i>
                </div>
            @endif

            <div style="flex-grow:1; min-width:280px;">
                <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
                    <span class="badge-pill badge-primary"><i class="bi bi-tag-fill"></i> {{ ucfirst($guide->type) }}</span>
                    <span class="badge-pill badge-info"><i class="bi bi-folder-fill"></i> {{ ucfirst($guide->category) }}</span>
                    
                    @php
                        $diffClass = ['mudah' => 'success', 'sedang' => 'warning', 'sulit' => 'danger'][$guide->difficulty] ?? 'info';
                    @endphp
                    <span class="badge-pill badge-{{ $diffClass }}"><i class="bi bi-speedometer2"></i> {{ ucfirst($guide->difficulty) }}</span>
                    
                    @if($guide->estimated_time)
                        <span class="badge-pill badge-info" style="background:#f0fdf4; color:#15803d; border-color:#bbf7d0;"><i class="bi bi-clock-fill"></i> {{ $guide->estimated_time }} Menit</span>
                    @endif
                    
                    @if($guide->is_featured)
                        <span class="badge-pill badge-warning" style="background:#fffbeb; color:#b45309; border-color:#fef3c7;"><i class="bi bi-star-fill"></i> Unggulan</span>
                    @endif
                </div>

                <h1 style="margin:0; font-size:28px; font-weight:800; color:var(--text-dark); letter-spacing:-0.5px;">{{ $guide->title }}</h1>
                <p style="margin:10px 0 0 0; font-size:14.5px; color:var(--text-muted); line-height:1.6; font-weight:500;">{{ $guide->short_description }}</p>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:10px; align-self:flex-start;">
                <span class="badge-status badge-{{ $guide->status === 'published' ? 'published' : 'draft' }}" style="font-size:12px; align-self:flex-end;">
                    {{ $guide->status === 'published' ? 'Published' : 'Draft' }}
                </span>
                <a href="{{ route('guides.edit', $guide->id) }}" class="btn-action btn-edit" style="justify-content:center;"><i class="bi bi-pencil-fill"></i> Edit Panduan</a>
            </div>
        </div>
    </div>

    <!-- Core Layout Grid -->
    <div class="guide-grid">
        <!-- Steps List (Left) -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card-panel" style="padding: 30px;">
                <h3 style="margin:0 0 20px 0; font-size:18px; font-weight:800; color:var(--text-dark); display:flex; align-items:center; gap:8px; border-bottom:2px solid #f1f5f9; padding-bottom:12px;">
                    <i class="bi bi-card-list" style="color:#6366f1;"></i> Langkah Demi Langkah Panduan
                </h3>

                <div class="steps-timeline">
                    @forelse($guide->steps as $index => $step)
                    <div class="step-item">
                        <div class="step-number-node">{{ $index + 1 }}</div>
                        <div class="step-content-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                <h4 style="margin:0; font-size:16px; font-weight:800; color:var(--primary-color);">{{ $step->title }}</h4>
                                @if($step->duration)
                                    <span style="font-size:12.5px; color:var(--text-muted); font-weight:600;"><i class="bi bi-stopwatch"></i> {{ $step->duration }} Detik</span>
                                @endif
                            </div>

                            @if($step->description)
                                <p style="margin:0 0 15px 0; font-size:14px; color:#334155; line-height:1.6;">{!! nl2br(e($step->description)) !!}</p>
                            @endif

                            @if($step->arabic)
                                <div class="arabic-text">{{ $step->arabic }}</div>
                            @endif

                            @if($step->latin)
                                <div class="latin-text"><i class="bi bi-chat-left-text-fill" style="font-size:11px; margin-right:4px; color:#6366f1;"></i> Bacaan: {{ $step->latin }}</div>
                            @endif

                            @if($step->translation)
                                <div class="translation-text">Artinya: "{{ $step->translation }}"</div>
                            @endif

                            <!-- Step Media Attachments -->
                            @if($step->hasMedia('step_image') || $step->hasMedia('step_audio') || $step->hasMedia('step_video'))
                            <div class="step-media-grid">
                                <!-- Image Preview -->
                                @if($step->hasMedia('step_image'))
                                <div class="media-preview-container">
                                    <div style="padding:8px 12px; font-size:11px; font-weight:700; color:#475569; border-bottom:1px solid #e2e8f0; background:#f8fafc; text-transform:uppercase;">Gambar Peraga</div>
                                    <a href="{{ $step->getFirstMediaUrl('step_image') }}" target="_blank">
                                        <img src="{{ $step->getFirstMediaUrl('step_image') }}" alt="Step Image">
                                    </a>
                                </div>
                                @endif

                                <!-- Video Preview -->
                                @if($step->hasMedia('step_video'))
                                <div class="media-preview-container">
                                    <div style="padding:8px 12px; font-size:11px; font-weight:700; color:#475569; border-bottom:1px solid #e2e8f0; background:#f8fafc; text-transform:uppercase;">Video Peraga</div>
                                    <video src="{{ $step->getFirstMediaUrl('step_video') }}" controls></video>
                                </div>
                                @endif

                                <!-- Audio Player -->
                                @if($step->hasMedia('step_audio'))
                                <div class="audio-player-box">
                                    <span style="font-size:11px; font-weight:700; color:#475569; text-transform:uppercase; display:flex; align-items:center; gap:6px;"><i class="bi bi-volume-up-fill" style="font-size:14px; color:#6366f1;"></i> Suara Tuntunan</span>
                                    <audio src="{{ $step->getFirstMediaUrl('step_audio') }}" controls class="audio-player"></audio>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center; padding:40px; color:var(--text-muted);">
                        <i class="bi bi-journal-x" style="font-size:42px; color:#94a3b8;"></i>
                        <p style="margin:12px 0 0 0; font-size:15px; font-weight:600;">Belum ada langkah yang dimasukkan untuk panduan ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Detail Meta Sidebar (Right) -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <!-- Benefits & Dalil -->
            <div class="card-panel" style="padding: 24px;">
                <h3 style="margin:0 0 16px 0; font-size:16px; font-weight:800; color:var(--text-dark); border-bottom:2px solid #f1f5f9; padding-bottom:10px; text-transform:uppercase; letter-spacing:0.5px;">
                    <i class="bi bi-gift-fill" style="color:#6366f1; margin-right:4px;"></i> Keutamaan & Pahala
                </h3>
                <p style="font-size:14px; line-height:1.6; color:#334155; margin:0; font-weight:500;">
                    {!! $guide->benefits ? nl2br(e($guide->benefits)) : '<span class="text-muted" style="font-style:italic;">Manfaat belum dimasukkan.</span>' !!}
                </p>
            </div>

            <div class="card-panel" style="padding: 24px;">
                <h3 style="margin:0 0 16px 0; font-size:16px; font-weight:800; color:var(--text-dark); border-bottom:2px solid #f1f5f9; padding-bottom:10px; text-transform:uppercase; letter-spacing:0.5px;">
                    <i class="bi bi-bookmark-star-fill" style="color:#6366f1; margin-right:4px;"></i> Dalil & Dasar Hukum
                </h3>
                <blockquote style="margin:0; font-size:14px; line-height:1.6; color:#0f172a; background:#f8fafc; padding:18px; border-radius:12px; border-left:4px solid #3b82f6; font-weight:500; box-shadow:inset 0 2px 4px rgba(0,0,0,0.01);">
                    {!! $guide->dalil ? nl2br(e($guide->dalil)) : '<span class="text-muted" style="font-style:italic;">Dalil rujukan belum dimasukkan.</span>' !!}
                </blockquote>
                
                @if($guide->source)
                    <div style="margin-top:14px; font-size:12.5px; color:var(--text-muted); font-weight:600;">
                        <i class="bi bi-journal-bookmark-fill" style="color:#6366f1; margin-right:4px;"></i> Kitab Rujukan: <span style="color:var(--text-dark);">{{ $guide->source }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

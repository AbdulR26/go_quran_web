@extends('layouts.app')

@section('title', $article->title)

@section('styles')
<style>
    .article-wrapper {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 30px;
        padding-bottom: 50px;
    }

    /* Back Button styling */
    .btn-back-detail {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        align-self: flex-start;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    .btn-back-detail:hover {
        background-color: var(--bg-main);
        transform: translateX(-3px);
    }

    /* Admin Action Notification Banner */
    .status-alert-banner {
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        flex-wrap: wrap;
    }
    
    .status-alert-pending {
        background-color: #fffbeb;
        border: 1px solid #fef3c7;
        color: #b45309;
    }

    .status-alert-rejected {
        background-color: #fef2f2;
        border: 1px solid #fee2e2;
        color: #b91c1c;
    }

    .status-alert-draft {
        background-color: #f9fafb;
        border: 1px solid #f3f4f6;
        color: #4b5563;
    }

    .banner-text-info {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
    }

    .banner-text-info i {
        font-size: 24px;
    }

    .banner-actions {
        display: flex;
        gap: 10px;
    }

    /* Hero Banner Area */
    .hero-banner-container {
        width: 100%;
        height: 380px;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .hero-banner-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-placeholder-bg {
        width: 100%;
        height: 100%;
        background: var(--primary-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.15);
    }

    /* Overlapping Content Card */
    .reading-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(31, 41, 112, 0.06);
        padding: 40px 50px;
        position: relative;
        margin-top: -100px;
        z-index: 10;
        border: 1px solid rgba(229, 231, 235, 0.5);
    }

    @media (max-width: 768px) {
        .reading-card {
            padding: 30px 20px;
            margin-top: -50px;
            border-radius: 16px;
        }
        .hero-banner-container {
            height: 250px;
        }
    }

    /* Category Pill and Status Badge */
    .badge-category {
        background-color: var(--primary-light);
        color: var(--primary-color);
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-status {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-draft { background-color: #f3f4f6; color: #4b5563; }
    .badge-pending { background-color: #fef3c7; color: #d97706; }
    .badge-published { background-color: #ecfdf5; color: #059669; }
    .badge-rejected { background-color: #fef2f2; color: #dc2626; }

    /* Metadata section */
    .article-title-detail {
        font-size: 32px;
        font-weight: 800;
        color: var(--primary-color);
        line-height: 1.35;
        margin: 16px 0 12px 0;
    }

    .meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .meta-left-group {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .meta-info-item {
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--primary-light);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
    }

    /* Excerpt Box style */
    .excerpt-callout {
        background-color: #fafafa;
        border-left: 4px solid var(--primary-color);
        padding: 20px 24px;
        border-radius: 4px 16px 16px 4px;
        font-size: 15.5px;
        font-style: italic;
        line-height: 1.6;
        color: #4b5563;
        margin-bottom: 30px;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.01);
    }

    /* Premium Typography for CKEditor Content */
    .article-rich-body {
        font-size: 16.5px;
        line-height: 1.85;
        color: #2d3748;
    }

    .article-rich-body p {
        margin-bottom: 22px;
    }

    .article-rich-body h2 {
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-color);
        margin: 35px 0 16px 0;
        border-bottom: 1px solid var(--primary-light);
        padding-bottom: 8px;
    }

    .article-rich-body h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-dark);
        margin: 28px 0 12px 0;
    }

    .article-rich-body blockquote {
        border-left: 4px solid var(--primary-color);
        background-color: var(--primary-light);
        padding: 16px 24px;
        border-radius: 4px 12px 12px 4px;
        font-style: italic;
        color: var(--primary-color);
        margin: 24px 0;
        font-size: 16px;
    }

    .article-rich-body ul, .article-rich-body ol {
        margin-left: 24px;
        margin-bottom: 22px;
    }

    .article-rich-body li {
        margin-bottom: 8px;
    }

    .article-rich-body a {
        color: var(--primary-color);
        text-decoration: underline;
        font-weight: 600;
        transition: color 0.2s;
    }
    
    .article-rich-body a:hover {
        color: #3746a6;
    }

    /* External Link Card */
    .source-link-card {
        background-color: #f9fafb;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-top: 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .source-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .source-icon {
        font-size: 24px;
        color: var(--primary-color);
        background-color: var(--primary-light);
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .source-title-text {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    .source-desc-text {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Buttons */
    .btn-premium {
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
    }

    .btn-edit-premium {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }
    .btn-edit-premium:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-1px);
    }

    .btn-approve-premium {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }
    .btn-approve-premium:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-reject-premium {
        background-color: #ef4444;
        color: white;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
    }
    .btn-reject-premium:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(239, 68, 68, 0.3);
    }
</style>
@endsection

@section('content')

    <div class="article-wrapper">
        
        <!-- Back Navigation Button -->
        <a href="{{ route('articles.index') }}" class="btn-back-detail">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
        </a>

        <!-- Status Alert Notification Banner (For Draft, Pending, or Rejected states) -->
        @if($article->status && $article->status->slug !== 'published')
            <div class="status-alert-banner status-alert-{{ $article->status->slug }}">
                <div class="banner-text-info">
                    @if($article->status->slug === 'pending')
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Menunggu Persetujuan Admin</strong>
                            <div style="font-size: 12px; opacity: 0.8; margin-top: 2px;">
                                Artikel ini baru saja diajukan penulis. Silakan tinjau sebelum dipublikasi ke portal publik.
                            </div>
                        </div>
                    @elseif($article->status->slug === 'draft')
                        <i class="bi bi-pencil-fill"></i>
                        <div>
                            <strong>Draft Artikel Penulis</strong>
                            <div style="font-size: 12px; opacity: 0.8; margin-top: 2px;">
                                Artikel ini masih berstatus draft pribadi dan belum diajukan untuk disetujui.
                            </div>
                        </div>
                    @elseif($article->status->slug === 'rejected')
                        <i class="bi bi-x-octagon-fill"></i>
                        <div>
                            <strong>Artikel Ditolak</strong>
                            <div style="font-size: 12px; opacity: 0.8; margin-top: 2px;">
                                Artikel ini telah ditolak oleh administrator dan tidak terpublikasi.
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Admin Action buttons inside the notification banner -->
                @if(auth()->user()->hasRole('admin') && $article->status->slug === 'pending')
                    <div class="banner-actions">
                        <form action="{{ route('articles.approve', $article->slug) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="button" class="btn-premium btn-approve-premium btn-confirm-show-approve">
                                <i class="bi bi-check-lg"></i> Setujui & Terbitkan
                            </button>
                        </form>
                        <form action="{{ route('articles.reject', $article->slug) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="button" class="btn-premium btn-reject-premium btn-confirm-show-reject">
                                <i class="bi bi-x-lg"></i> Tolak Artikel
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif

        <!-- Banner Hero Image Section -->
        <div class="hero-banner-container">
            @php
                $bannerUrl = $article->hasMedia('banner') 
                    ? $article->getFirstMediaUrl('banner') 
                    : ($article->banner ? asset('storage/' . $article->banner) : null);
                
                if (!$bannerUrl) {
                    $bannerUrl = $article->hasMedia('cover') 
                        ? $article->getFirstMediaUrl('cover') 
                        : ($article->image ? asset('storage/' . $article->image) : null);
                }
            @endphp

            @if($bannerUrl)
                <img src="{{ $bannerUrl }}" alt="Hero Banner" class="hero-banner-img">
            @else
                <div class="hero-placeholder-bg">
                    <i class="bi bi-journal-text" style="font-size: 96px;"></i>
                </div>
            @endif
        </div>

        <!-- Overlapping Reading Card Container -->
        <div class="reading-card">
            
            <!-- Category and Status Badges -->
            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                <span class="badge-category">{{ $article->category->name ?? 'Tanpa Kategori' }}</span>
                @if($article->status)
                    <span class="badge-status badge-{{ $article->status->slug }}">{{ $article->status->name }}</span>
                @endif
            </div>

            <!-- Article Title -->
            <h1 class="article-title-detail">{{ $article->title }}</h1>

            <!-- Metadata Info Bar (Author & Update date) -->
            <div class="meta-bar">
                <div class="meta-left-group">
                    <div class="meta-info-item">
                        <div class="meta-avatar">
                            {{ strtoupper(substr($article->author->name ?? 'A', 0, 1)) }}
                        </div>
                        <span style="color: var(--text-dark); font-weight: 600;">{{ $article->author->name ?? 'Anonim' }}</span>
                    </div>
                    <div style="color: var(--border-color);">|</div>
                    <div class="meta-info-item">
                        <i class="bi bi-clock-history"></i>
                        <span>Diupdate {{ $article->updated_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    @if($article->published_at)
                        <div style="color: var(--border-color);">|</div>
                        <div class="meta-info-item" style="color: #059669; font-weight: 500;">
                            <i class="bi bi-globe2"></i>
                            <span>Diterbitkan {{ $article->published_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    @endif
                </div>

                <!-- Edit Action -->
                @if(auth()->user()->hasRole('admin') || $article->user_id === auth()->id())
                    <div>
                        <a href="{{ route('articles.edit', $article->slug) }}" class="btn-premium btn-edit-premium">
                            <i class="bi bi-pencil-square"></i> Edit Tulisan
                        </a>
                    </div>
                @endif
            </div>

            <!-- Excerpt / Ringkasan Singkat -->
            @if($article->excerpt)
                <div class="excerpt-callout">
                    {{ $article->excerpt }}
                </div>
            @endif

            <!-- Main Content Area with rich-text styling -->
            <div class="article-rich-body">
                {!! $article->body !!}
            </div>

            <!-- External Reference URL Link Card -->
            @if($article->url)
                <div class="source-link-card">
                    <div class="source-left">
                        <div class="source-icon">
                            <i class="bi bi-link-45deg"></i>
                        </div>
                        <div>
                            <span class="source-title-text">Tautan Referensi Eksternal</span>
                            <div class="source-desc-text">Klik tombol di sebelah kanan untuk mengunjungi tautan sumber artikel ini.</div>
                        </div>
                    </div>
                    <a href="{{ $article->url }}" target="_blank" class="btn-premium" style="background-color: var(--primary-color); color: white;">
                        <i class="bi bi-box-arrow-up-right"></i> Kunjungi Sumber
                    </a>
                </div>
            @endif

        </div>

    </div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script>
    $(document).ready(function() {
        // SweetAlert2 - Konfirmasi Setuju Detail
        $('.btn-confirm-show-approve').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            
            Swal.fire({
                title: 'Setujui Artikel?',
                text: 'Artikel ini akan diterbitkan secara publik!',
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

        // SweetAlert2 - Konfirmasi Tolak Detail
        $('.btn-confirm-show-reject').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            
            Swal.fire({
                title: 'Tolak Artikel?',
                text: 'Artikel ini akan ditolak dan dikembalikan ke penulis!',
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

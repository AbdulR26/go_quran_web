@extends('layouts.public')

@section('title', 'Selamat Datang di Go Qur\'an')

@section('styles')
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #c084fc 100%);
        color: white;
        padding: 100px 24px;
        text-align: center;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 50px 50px;
        box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.5);
    }

    .hero-pattern {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.1;
        background-image: radial-gradient(circle at 20% 30%, #ffffff 1px, transparent 1px),
                          radial-gradient(circle at 75% 60%, #ffffff 1px, transparent 1px);
        background-size: 40px 40px;
        pointer-events: none;
    }

    .hero-container {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 850;
        letter-spacing: -1px;
        margin-bottom: 20px;
        line-height: 1.15;
    }

    .hero-subtitle {
        font-size: 19px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 400;
        margin-bottom: 35px;
    }

    .hero-search-box {
        background: white;
        padding: 8px 8px 8px 24px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        max-width: 600px;
        margin: 0 auto;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .hero-search-box i {
        color: #94a3b8;
        font-size: 20px;
        margin-right: 12px;
    }

    .hero-search-input {
        border: none;
        outline: none;
        flex-grow: 1;
        font-size: 16px;
        font-weight: 500;
        color: #1e293b;
    }

    .hero-search-btn {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .hero-search-btn:hover {
        transform: scale(1.02);
    }

    /* Section Styles */
    .section-container {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 24px;
        box-sizing: border-box;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 35px;
    }

    .section-title-box {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .section-subtitle {
        font-size: 12px;
        color: var(--primary-color);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    /* Grid Layouts */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
    }

    /* Guide Cards */
    .guide-portal-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        position: relative;
    }

    .guide-portal-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }

    .card-thumbnail-container {
        height: 200px;
        position: relative;
        background: #f1f5f9;
        overflow: hidden;
    }

    .card-thumbnail-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .guide-portal-card:hover .card-thumbnail-container img {
        transform: scale(1.05);
    }

    .card-badge-container {
        position: absolute;
        top: 16px;
        left: 16px;
        display: flex;
        gap: 8px;
        z-index: 5;
    }

    .card-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge-guide-type {
        background: rgba(255, 255, 255, 0.9);
        color: #1e293b;
    }

    .badge-guide-difficulty {
        background: rgba(99, 102, 241, 0.85);
        color: white;
    }

    .card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .card-category {
        font-size: 11.5px;
        font-weight: 800;
        color: var(--primary-color);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .card-title {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px 0;
        line-height: 1.35;
    }

    .card-excerpt {
        font-size: 14px;
        color: #475569;
        line-height: 1.5;
        margin: 0 0 20px 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-meta {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    /* Article Card Styles (Clean and modern) */
    .article-portal-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .article-portal-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }

    .article-banner-container {
        height: 220px;
        overflow: hidden;
        background-color: #f1f5f9;
    }

    .article-banner-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .article-portal-card:hover .article-banner-container img {
        transform: scale(1.05);
    }

    .article-author-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .author-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #e2e8f0;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 11px;
    }

    /* Decorative Shapes for Premium look */
    .dec-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }

    .dec-1 { width: 300px; height: 300px; top: -100px; left: -100px; }
    .dec-2 { width: 200px; height: 200px; bottom: -50px; right: -50px; }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 34px;
        }
        .hero-subtitle {
            font-size: 16px;
        }
        .cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="dec-circle dec-1"></div>
    <div class="dec-circle dec-2"></div>
    <div class="hero-pattern"></div>
    
    <div class="hero-container">
        <h1 class="hero-title">Tingkatkan Pemahaman & Ibadah Anda Bersama Go Qur'an</h1>
        <p class="hero-subtitle">Temukan artikel keislaman yang menyejukkan hati dan panduan ibadah harian yang praktis, sahih, serta mudah diikuti.</p>
        
        <div class="hero-search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari panduan sholat, wudhu, artikel..." class="hero-search-input" id="search-input">
            <button class="hero-search-btn" onclick="performSearch()">Cari</button>
        </div>
    </div>
</section>

<!-- Guides Section -->
<section class="section-container" id="guides-section">
    <div class="section-header">
        <div class="section-title-box">
            <span class="section-subtitle">Tuntunan Praktis</span>
            <h2 class="section-title">Panduan Ibadah Harian</h2>
        </div>
    </div>

    @if($guides->isEmpty())
        <div style="text-align:center; padding: 40px; background:#ffffff; border-radius:24px; border:1px solid #e2e8f0; color:#64748b;">
            <i class="bi bi-book" style="font-size: 40px; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
            Belum ada panduan ibadah yang diterbitkan.
        </div>
    @else
        <div class="cards-grid">
            @foreach($guides as $guide)
                @php
                    $thumbUrl = $guide->getFirstMediaUrl('thumbnail');
                @endphp
                <a href="{{ route('public.guides.show', $guide->id) }}" class="guide-portal-card search-item" data-title="{{ strtolower($guide->title) }}" data-desc="{{ strtolower($guide->short_description) }}">
                    <div class="card-thumbnail-container">
                        <div class="card-badge-container">
                            <span class="card-badge badge-guide-type">{{ $guide->type }}</span>
                            <span class="card-badge badge-guide-difficulty">{{ $guide->difficulty }}</span>
                        </div>
                        @if($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="{{ $guide->title }}">
                        @else
                            <!-- Colored Gradient Placeholder -->
                            <div style="width:100%; height:100%; background: linear-gradient(135deg, #a5b4fc 0%, #c084fc 100%);"></div>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="card-category">{{ $guide->category }}</span>
                        <h3 class="card-title">{{ $guide->title }}</h3>
                        <p class="card-excerpt">{{ strip_tags($guide->short_description) }}</p>
                        <div class="card-meta">
                            <span><i class="bi bi-clock"></i> {{ $guide->estimated_time ?: '5' }} Menit</span>
                            <span>{{ $guide->steps()->count() }} Langkah <i class="bi bi-arrow-right-short"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

<!-- Articles Section -->
<section class="section-container" id="articles-section" style="margin-top: 100px;">
    <div class="section-header">
        <div class="section-title-box">
            <span class="section-subtitle">Wawasan Keislaman</span>
            <h2 class="section-title">Artikel Terbaru</h2>
        </div>
    </div>

    @if($articles->isEmpty())
        <div style="text-align:center; padding: 40px; background:#ffffff; border-radius:24px; border:1px solid #e2e8f0; color:#64748b;">
            <i class="bi bi-journal-text" style="font-size: 40px; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
            Belum ada artikel yang diterbitkan.
        </div>
    @else
        <div class="cards-grid">
            @foreach($articles as $article)
                @php
                    $bannerUrl = $article->getFirstMediaUrl('banner');
                @endphp
                <a href="{{ route('public.articles.show', $article->slug) }}" class="article-portal-card search-item" data-title="{{ strtolower($article->title) }}" data-desc="{{ strtolower($article->excerpt) }}">
                    <div class="article-banner-container">
                        @if($bannerUrl)
                            <img src="{{ $bannerUrl }}" alt="{{ $article->title }}">
                        @else
                            <div style="width:100%; height:100%; background: linear-gradient(135deg, #fbcfe8 0%, #fda4af 100%);"></div>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="card-category">{{ $article->category ? $article->category->name : 'Keislaman' }}</span>
                        <h3 class="card-title">{{ $article->title }}</h3>
                        <p class="card-excerpt">{{ strip_tags($article->excerpt) }}</p>
                        <div class="card-meta">
                            <div class="article-author-info">
                                <div class="author-avatar">
                                    {{ strtoupper(substr($article->author ? $article->author->name : 'G', 0, 1)) }}
                                </div>
                                <span>{{ $article->author ? $article->author->name : 'Penulis' }}</span>
                            </div>
                            <span>{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : $article->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection

@section('scripts')
<script>
    function performSearch() {
        const query = $('#search-input').val().toLowerCase().trim();
        if (query === "") {
            $('.search-item').show();
            return;
        }

        $('.search-item').each(function() {
            const title = $(this).attr('data-title');
            const desc = $(this).attr('data-desc');
            
            if (title.includes(query) || desc.includes(query)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    // Live search on typing
    $('#search-input').on('keyup', function() {
        performSearch();
    });
</script>
@endsection

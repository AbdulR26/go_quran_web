@extends('layouts.public')

@section('title', $article->title)

@section('styles')
<style>
    .article-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 2.5fr 1fr;
        gap: 40px;
        box-sizing: border-box;
    }

    @media (max-width: 991px) {
        .article-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }

    .article-main {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .article-header {
        margin-bottom: 24px;
    }

    .article-category {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary-color);
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 12px;
    }

    .article-title {
        font-size: 36px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 16px 0;
        line-height: 1.25;
        letter-spacing: -0.5px;
    }

    .article-meta {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 14px;
        color: #64748b;
        font-weight: 500;
        padding-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 24px;
    }

    .author-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #334155;
    }

    .author-avatar-small {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #6366f1;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
    }

    .article-banner {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 30px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
    }

    .article-body {
        font-size: 16px;
        line-height: 1.8;
        color: #334155;
    }

    .article-body p {
        margin-bottom: 20px;
    }

    /* Sidebar Styles */
    .sidebar-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 20px 0;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .sidebar-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .recommendation-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .recommendation-item {
        display: flex;
        gap: 16px;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
    }

    .recommendation-item:hover {
        transform: translateX(4px);
    }

    .recommendation-thumb {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
        flex-shrink: 0;
        background: #f1f5f9;
    }

    .recommendation-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 6px;
    }

    .recommendation-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .recommendation-date {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
<div class="article-container">
    <!-- Main Content -->
    <article class="article-main">
        <div class="article-header">
            <span class="article-category">{{ $article->category ? $article->category->name : 'Keislaman' }}</span>
            <h1 class="article-title">{{ $article->title }}</h1>
            
            <div class="article-meta">
                <div class="author-badge">
                    <div class="author-avatar-small">
                        {{ strtoupper(substr($article->author ? $article->author->name : 'G', 0, 1)) }}
                    </div>
                    <span>{{ $article->author ? $article->author->name : 'Penulis' }}</span>
                </div>
                <span>&bull;</span>
                <span><i class="bi bi-calendar3"></i> {{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : $article->created_at->translatedFormat('d M Y') }}</span>
            </div>
        </div>

        @php
            $bannerUrl = $article->getFirstMediaUrl('banner');
        @endphp
        @if($bannerUrl)
            <img src="{{ $bannerUrl }}" alt="{{ $article->title }}" class="article-banner">
        @endif

        <div class="article-body">
            {!! $article->body !!}
        </div>
    </article>

    <!-- Sidebar Recommendations -->
    <aside class="sidebar-aside">
        <div class="sidebar-card">
            <h3 class="sidebar-title">Artikel Lainnya</h3>
            
            @if($latestArticles->isEmpty())
                <p style="font-size:14px; color:#64748b; margin:0;">Belum ada artikel lainnya.</p>
            @else
                <div class="recommendation-list">
                    @foreach($latestArticles as $latest)
                        @php
                            $recBannerUrl = $latest->getFirstMediaUrl('banner');
                        @endphp
                        <a href="{{ route('public.articles.show', $latest->slug) }}" class="recommendation-item">
                            @if($recBannerUrl)
                                <img src="{{ $recBannerUrl }}" alt="{{ $latest->title }}" class="recommendation-thumb">
                            @else
                                <div class="recommendation-thumb" style="background: linear-gradient(135deg, #fbcfe8 0%, #fda4af 100%);"></div>
                            @endif
                            <div class="recommendation-info">
                                <h4 class="recommendation-title">{{ $latest->title }}</h4>
                                <span class="recommendation-date">{{ $latest->published_at ? $latest->published_at->translatedFormat('d M Y') : $latest->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>
</div>
@endsection

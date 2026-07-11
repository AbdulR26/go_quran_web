 @extends('layouts.app')

@section('title', 'Edit Artikel')

@section('styles')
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
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background-color: var(--bg-main);
        font-size: 14px;
        color: var(--text-dark);
        outline: none;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(31, 41, 112, 0.08);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-body-editor {
        min-height: 350px;
        font-family: inherit;
        line-height: 1.6;
    }

    .ck-editor__editable {
        min-height: 350px !important;
        background-color: var(--white) !important;
        color: var(--text-dark) !important;
        border-radius: 0 0 10px 10px !important;
    }
    
    .ck-toolbar {
        border-radius: 10px 10px 0 0 !important;
        background-color: var(--bg-main) !important;
        border-color: var(--border-color) !important;
    }

    /* Image upload box */
    .upload-box {
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        background-color: var(--bg-main);
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }

    .upload-box:hover {
        border-color: var(--primary-color);
        background-color: var(--white);
    }

    .btn-generate-ai {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        background: linear-gradient(135deg, #a855f7 0%, #6366f1 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.2);
    }

    .btn-generate-ai:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.35);
    }

    .btn-generate-ai:disabled {
        background: #9ca3af !important;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .upload-icon {
        font-size: 28px;
        color: var(--primary-color);
        margin-bottom: 8px;
        display: block;
    }

    .upload-text {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-dark);
    }

    .upload-hint {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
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
        margin-top: 10px;
        position: relative;
    }

    .preview-img {
        width: 100%;
        border-radius: 8px;
        max-height: 150px;
        object-fit: cover;
        border: 1px solid var(--border-color);
    }

    /* Buttons */
    .button-group {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-save {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(31, 41, 112, 0.25);
    }

    .btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(31, 41, 112, 0.35);
    }

    .btn-back {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background-color: var(--bg-main);
    }

    .sidebar-widget {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }

    .widget-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary-color);
        margin-bottom: 16px;
        border-bottom: 2px solid var(--primary-light);
        padding-bottom: 6px;
        letter-spacing: 0.5px;
    }
</style>
@endsection

@section('content')

    <div style="margin-bottom: 24px;">
        <a href="{{ route('articles.index') }}" class="btn-back" style="padding: 8px 16px; font-size: 13px; margin-bottom: 12px;">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
        <h2 style="font-size: 22px; font-weight: 700; color: var(--text-dark);">Edit Artikel: {{ $article->title }}</h2>
    </div>

    <form action="{{ route('articles.update', $article->slug) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-container">
            
            <!-- Left Side: Main Editor Form -->
            <div class="card-custom">
                
                <div class="form-group">
                    <label class="form-label" for="articleTitle">Judul Artikel</label>
                    <input type="text" name="title" id="articleTitle" class="form-control" placeholder="Tulis judul artikel..." value="{{ old('title', $article->title) }}" required>
                    @error('title')
                        <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="articleExcerpt">Ringkasan Pendek (Excerpt)</label>
                    <textarea name="excerpt" id="articleExcerpt" rows="3" class="form-control form-textarea" placeholder="Tulis ringkasan... ">{{ old('excerpt', $article->excerpt) }}</textarea>
                    <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Maksimal 500 karakter.</span>
                    @error('excerpt')
                        <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="articleBody">Konten Artikel</label>
                    <textarea name="body" id="articleBody" class="form-control form-body-editor">{{ old('body', $article->body) }}</textarea>
                    @error('body')
                        <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <!-- Right Side: Sidebar Settings -->
            <div>
                <!-- Publish Widget -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">Penerbitan</h4>
                    
                    <div class="form-group">
                        <label class="form-label" for="articleStatus">Status</label>
                        <select name="status" id="articleStatus" class="form-control">
                            @foreach($statuses as $status)
                                <option value="{{ $status->slug }}" {{ old('status', $article->status ? $article->status->slug : 'draft') === $status->slug ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-save" style="width: 100%; justify-content: center;">
                            <i class="bi bi-save-fill"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>

                <!-- Category Widget -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">Kategori</h4>
                    
                    <div class="form-group">
                        <label class="form-label" for="articleCategory">Kategori Artikel</label>
                        <select name="category_id" id="articleCategory" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Custom Link URL Widget -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">Tautan Kustom (URL)</h4>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="articleUrl">Link Eksternal / Sumber</label>
                        <input type="url" name="url" id="articleUrl" class="form-control" placeholder="https://example.com/sumber" value="{{ old('url', $article->url) }}">
                        @error('url')
                            <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Media Cover & Banner Widget -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">Media Gambar</h4>
                    
                    <!-- Cover Image -->
                    <div class="form-group">
                        <label class="form-label">Gambar Sampul (Cover)</label>
                        <div class="upload-box">
                            <i class="bi bi-image upload-icon"></i>
                            <span class="upload-text" id="coverUploadText">Ubah Gambar Cover</span>
                            <span class="upload-hint">Min. 300x300 px (Max 2MB)</span>
                            <input type="file" name="image" id="coverInput" class="file-input" accept="image/*" onchange="previewFile(this, 'cover')">
                        </div>
                        <input type="hidden" name="image_ai" id="coverAiInput">
                        <button type="button" class="btn-generate-ai" id="btnGenCover" onclick="generateAiImage('cover')">
                            <i class="bi bi-cpu"></i> Generate AI Cover
                        </button>
                        @php
                            $coverUrl = $article->hasMedia('cover') 
                                ? $article->getFirstMediaUrl('cover') 
                                : ($article->image ? asset('storage/' . $article->image) : '');
                        @endphp
                        <div class="preview-container" id="coverPreviewContainer" style="display: {{ $coverUrl ? 'block' : 'none' }}">
                            <img src="{{ $coverUrl }}" id="coverPreview" class="preview-img">
                        </div>
                        @error('image')
                            <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Banner Image -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Gambar Banner</label>
                        <div class="upload-box">
                            <i class="bi bi-aspect-ratio upload-icon"></i>
                            <span class="upload-text" id="bannerUploadText">Ubah Gambar Banner</span>
                            <span class="upload-hint">Format Lanskap Min. 800x300 px (Max 2MB)</span>
                            <input type="file" name="banner" id="bannerInput" class="file-input" accept="image/*" onchange="previewFile(this, 'banner')">
                        </div>
                        <input type="hidden" name="banner_ai" id="bannerAiInput">
                        <button type="button" class="btn-generate-ai" id="btnGenBanner" onclick="generateAiImage('banner')">
                            <i class="bi bi-cpu"></i> Generate AI Banner
                        </button>
                        @php
                            $bannerUrl = $article->hasMedia('banner') 
                                ? $article->getFirstMediaUrl('banner') 
                                : ($article->banner ? asset('storage/' . $article->banner) : '');
                        @endphp
                        <div class="preview-container" id="bannerPreviewContainer" style="display: {{ $bannerUrl ? 'block' : 'none' }}">
                            <img src="{{ $bannerUrl }}" id="bannerPreview" class="preview-img">
                        </div>
                        @error('banner')
                            <span style="font-size: 12px; color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

            </div>

        </div>
    </form>

@endsection

@section('scripts')
<!-- CKEditor CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#articleBody'), {
            toolbar: [ 
                'heading', '|', 
                'bold', 'italic', 'link', 'blockQuote', '|', 
                'bulletedList', 'numberedList', '|', 
                'undo', 'redo' 
            ]
        })
        .catch(error => {
            console.error(error);
        });

    function previewFile(input, type) {
        const file = input.files[0];
        const previewContainer = document.getElementById(`${type}PreviewContainer`);
        const preview = document.getElementById(`${type}Preview`);
        const uploadText = document.getElementById(`${type}UploadText`);

        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
                uploadText.innerText = file.name;
                // Clear AI input since manual file takes priority
                document.getElementById(`${type}AiInput`).value = '';
            }
            
            reader.readAsDataURL(file);
        }
    }

    function generateAiImage(type) {
        const titleInput = document.getElementById('articleTitle');
        const title = titleInput ? titleInput.value.trim() : '';

        if (!title) {
            Swal.fire({
                icon: 'warning',
                title: 'Judul Diperlukan',
                text: 'Silakan isi judul artikel terlebih dahulu untuk menjadi referensi AI.',
                confirmButtonColor: '#6366f1'
            });
            return;
        }

        const btn = document.getElementById(type === 'cover' ? 'btnGenCover' : 'btnGenBanner');
        const originalText = btn.innerHTML;
        
        // Show loading state
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 1rem; height: 1rem; border-width: 0.15em; margin-right: 4px;"></span> Generating...`;

        fetch('/api/media/generate-ai', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
                title: title,
                type: type
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(res => {
            if (res.success) {
                // Set hidden input value
                document.getElementById(`${type}AiInput`).value = res.data.media_id;
                
                // Show preview
                const previewContainer = document.getElementById(`${type}PreviewContainer`);
                const preview = document.getElementById(`${type}Preview`);
                const uploadText = document.getElementById(`${type}UploadText`);
                
                preview.src = res.data.url;
                previewContainer.style.display = 'block';
                uploadText.innerText = `AI Generated: ${res.data.media_id}.jpg`;
                
                Swal.fire({
                    icon: 'success',
                    title: 'Gambar Berhasil Dibuat',
                    text: 'Gambar AI berhasil dimuat ke dalam preview.',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                throw new Error(res.message || 'Terjadi kesalahan');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Gagal Membuat Gambar',
                text: err.message || 'Koneksi API bermasalah atau limitasi model tercapai.',
                confirmButtonColor: '#ef4444'
            });
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
    }
</script>
@endsection

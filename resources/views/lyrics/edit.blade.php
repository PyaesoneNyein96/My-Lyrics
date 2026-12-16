@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0"><i class="bi bi-pencil me-2"></i>Edit Lyric</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('lyrics.update', $lyric) }}">
                    @csrf @method('PUT')

                    <div class="row mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $lyric->title) }}" required>
                        @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="row mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $lyric->slug) }}">
                        @error('slug') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="row mb-3">
                        <label for="content" class="form-label">Lyrics Content</label>
                        <div id="editor" style="min-height: 300px;">{{ old('content', $lyric->content) }}</div>
                        <input type="hidden" name="content" id="content-input">
                        @error('content') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        <div class="form-text">Use the rich text editor to format your lyrics.</div>
                    </div>

                    <div class="row mb-3">
                        <label for="artist_id" class="form-label">Artist</label>
                        <select name="artist_id" id="artist_id" class="form-select">
                            <option value="">Select an artist</option>
                            @foreach ($artists as $artist)
                                <option value="{{ $artist->id }}" {{ old('artist_id', $lyric->artist_id) == $artist->id ? 'selected' : '' }}>
                                    {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-3">
                        <label for="album_id" class="form-label">Album</label>
                        <select name="album_id" id="album_id" class="form-select">
                            <option value="">Select an album</option>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}" {{ old('album_id', $lyric->album_id) == $album->id ? 'selected' : '' }}>
                                    {{ $album->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $lyric->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-3">
                        <label for="youtube_url" class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" id="youtube_url" class="form-control @error('youtube_url') is-invalid @enderror"
                               value="{{ old('youtube_url', $lyric->youtube_url) }}">
                        @error('youtube_url') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="row mb-3 form-check">
                        <input type="checkbox" name="is_published" id="is_published" class="form-check-input" value="1"
                               {{ old('is_published', $lyric->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">Published</label>
                    </div>

                    <div class="row mb-3">
                        <label for="views" class="form-label">Views</label>
                        <input type="number" name="views" id="views" class="form-control" value="{{ old('views', $lyric->views) }}" min="0">
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('lyrics.index') }}" class="btn btn-secondary">Cancel</a>
                        <a href="{{ route('lyrics.show', $lyric) }}" class="btn btn-outline-primary">View</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update Lyric</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('content-input').value = quill.root.innerHTML;
    });
</script>
@endsection

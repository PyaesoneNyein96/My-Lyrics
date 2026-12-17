@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl">
    <section class="app-card">
        <header class="app-card-header bg-sky-600 text-white">
            <h1 class="text-lg font-semibold">Edit Lyric</h1>
        </header>
        <div class="app-card-body">
            <form method="POST" action="{{ route('lyrics.update', $lyric) }}">
                @csrf @method('PUT')

                <div class="mb-5">
                    <label for="title" class="app-label">Title <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" id="title"
                           class="app-input @error('title') app-input-error @enderror"
                           value="{{ old('title', $lyric->title) }}" required>
                    @error('title') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="slug" class="app-label">Slug</label>
                    <input type="text" name="slug" id="slug"
                           class="app-input @error('slug') app-input-error @enderror"
                           value="{{ old('slug', $lyric->slug) }}">
                    @error('slug') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="editor" class="app-label">Lyrics Content</label>
                    <div id="editor" class="min-h-[300px] rounded-lg"></div>
                    <textarea id="initial-content" class="hidden">{{ old('content', $lyric->content) }}</textarea>
                    <input type="hidden" name="content" id="content-input">
                    @error('content') <span class="app-error">{{ $message }}</span> @enderror
                    <p class="app-help">Use the rich text editor to format your lyrics.</p>
                </div>

                <div class="mb-5">
                    <label for="artist_id" class="app-label">Artist</label>
                    <select name="artist_id" id="artist_id" class="app-input">
                        <option value="">Select an artist</option>
                        @foreach ($artists as $artist)
                            <option value="{{ $artist->id }}" {{ old('artist_id', $lyric->artist_id) == $artist->id ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label for="album_id" class="app-label">Album</label>
                    <select name="album_id" id="album_id" class="app-input">
                        <option value="">Select an album</option>
                        @foreach ($albums as $album)
                            <option value="{{ $album->id }}" {{ old('album_id', $lyric->album_id) == $album->id ? 'selected' : '' }}>
                                {{ $album->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label for="category_id" class="app-label">Category</label>
                    <select name="category_id" id="category_id" class="app-input">
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $lyric->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label for="youtube_url" class="app-label">YouTube URL</label>
                    <input type="url" name="youtube_url" id="youtube_url"
                           class="app-input @error('youtube_url') app-input-error @enderror"
                           value="{{ old('youtube_url', $lyric->youtube_url) }}">
                    @error('youtube_url') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5 flex items-center gap-2">
                    <input type="checkbox" name="is_published" id="is_published" value="1"
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                           {{ old('is_published', $lyric->is_published) ? 'checked' : '' }}>
                    <label for="is_published" class="text-sm font-medium">Published</label>
                </div>

                <div class="mb-5">
                    <label for="views" class="app-label">Views</label>
                    <input type="number" name="views" id="views" class="app-input"
                           value="{{ old('views', $lyric->views) }}" min="0">
                    @error('views') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-wrap justify-between gap-3 border-t pt-5" style="border-color: var(--app-border)">
                    <a href="{{ route('lyrics.index') }}" class="app-button app-button-secondary">Cancel</a>
                    <div class="flex gap-2">
                        <a href="{{ route('lyrics.show', $lyric) }}" class="app-button app-button-outline">View</a>
                        <button type="submit" class="app-button app-button-primary">Update Lyric</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    const lyricEditor = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    const initialLyricContent = document.getElementById('initial-content').value;
    if (initialLyricContent) {
        lyricEditor.clipboard.dangerouslyPasteHTML(initialLyricContent);
    }

    document.querySelector('form').addEventListener('submit', function () {
        document.getElementById('content-input').value = lyricEditor.root.innerHTML;
    });
</script>
@endsection

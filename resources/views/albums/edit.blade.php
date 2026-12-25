@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl">
    <section class="app-card">
        <header class="app-card-header bg-sky-600 text-white">
            <h1 class="text-lg font-semibold">Edit Album</h1>
        </header>
        <div class="app-card-body">
            <form method="POST" action="{{ route('albums.update', $album) }}">
                @csrf @method('PUT')

                <div class="mb-5">
                    <label for="title" class="app-label">Album Title <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" id="title"
                           class="app-input @error('title') app-input-error @enderror"
                           value="{{ old('title', $album->title) }}" required>
                    @error('title') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="artist_id" class="app-label">Artist</label>
                    <select name="artist_id" id="artist_id" class="app-input">
                        <option value="">Select an artist</option>
                        @foreach ($artists as $artist)
                            <option value="{{ $artist->id }}" {{ old('artist_id', $album->artist_id) == $artist->id ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-between gap-3 border-t pt-5" style="border-color: var(--app-border)">
                    <a href="{{ route('albums.index') }}" class="app-button app-button-secondary">Cancel</a>
                    <div class="flex gap-2">
                        <a href="{{ route('albums.show', $album) }}" class="app-button app-button-outline">View</a>
                        <button type="submit" class="app-button app-button-primary">Update Album</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

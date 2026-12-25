@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl">
    <section class="app-card">
        <header class="app-card-header bg-indigo-600 text-white">
            <h1 class="text-lg font-semibold">Add New Album</h1>
        </header>
        <div class="app-card-body">
            <form method="POST" action="{{ route('albums.store') }}">
                @csrf

                <div class="mb-5">
                    <label for="title" class="app-label">Album Title <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" id="title"
                           class="app-input @error('title') app-input-error @enderror"
                           value="{{ old('title') }}" placeholder="e.g. A Night at the Opera" required>
                    @error('title') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="artist_id" class="app-label">Artist</label>
                    <select name="artist_id" id="artist_id" class="app-input">
                        <option value="">Select an artist</option>
                        @foreach ($artists as $artist)
                            <option value="{{ $artist->id }}" {{ old('artist_id') == $artist->id ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="app-help">Leave blank if the artist is not in the list yet.</p>
                </div>

                <div class="flex justify-between gap-3 border-t pt-5" style="border-color: var(--app-border)">
                    <a href="{{ route('albums.index') }}" class="app-button app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button app-button-primary">Save Album</button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

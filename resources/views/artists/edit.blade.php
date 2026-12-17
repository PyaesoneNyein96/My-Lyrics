@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl">
    <section class="app-card">
        <header class="app-card-header bg-sky-600 text-white">
            <h1 class="text-lg font-semibold">Edit Artist</h1>
        </header>
        <div class="app-card-body">
            <form method="POST" action="{{ route('artists.update', $artist) }}">
                @csrf @method('PUT')

                <div class="mb-5">
                    <label for="name" class="app-label">Artist Name <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" id="name"
                           class="app-input @error('name') app-input-error @enderror"
                           value="{{ old('name', $artist->name) }}" required>
                    @error('name') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="type" class="app-label">Type <span class="text-rose-600">*</span></label>
                    <select name="type" id="type" class="app-input @error('type') app-input-error @enderror" required>
                        <option value="band" {{ old('type', $artist->type) === 'band' ? 'selected' : '' }}>Band</option>
                        <option value="solo" {{ old('type', $artist->type) === 'solo' ? 'selected' : '' }}>Solo artist</option>
                    </select>
                    @error('type') <span class="app-error">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-between gap-3 border-t pt-5" style="border-color: var(--app-border)">
                    <a href="{{ route('artists.index') }}" class="app-button app-button-secondary">Cancel</a>
                    <div class="flex gap-2">
                        <a href="{{ route('artists.show', $artist) }}" class="app-button app-button-outline">View</a>
                        <button type="submit" class="app-button app-button-primary">Update Artist</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

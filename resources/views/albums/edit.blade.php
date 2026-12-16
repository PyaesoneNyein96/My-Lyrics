@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0"><i class="bi bi-pencil me-2"></i>Edit Album</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('albums.update', $album) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Album Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $album->title) }}" required>
                        @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="artist_id" class="form-label">Artist</label>
                        <select name="artist_id" id="artist_id" class="form-select">
                            <option value="">Select an artist</option>
                            @foreach ($artists as $artist)
                                <option value="{{ $artist->id }}" {{ old('artist_id', $album->artist_id) == $artist->id ? 'selected' : '' }}>
                                    {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('albums.index') }}" class="btn btn-secondary">Cancel</a>
                        <a href="{{ route('albums.show', $album) }}" class="btn btn-outline-primary">View</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update Album</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
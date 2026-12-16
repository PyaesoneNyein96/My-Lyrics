@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0"><i class="bi bi-plus-lg me-2"></i>Add New Album</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('albums.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Album Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="e.g. A Night at the Opera" required>
                        @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="artist_id" class="form-label">Artist</label>
                        <select name="artist_id" id="artist_id" class="form-select">
                            <option value="">Select an artist</option>
                            @foreach ($artists as $artist)
                                <option value="{{ $artist->id }}" {{ old('artist_id') == $artist->id ? 'selected' : '' }}>
                                    {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Leave blank if the artist is not in the list yet.</div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('albums.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Album</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
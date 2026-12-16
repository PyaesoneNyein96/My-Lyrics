@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0"><i class="bi bi-plus-lg me-2"></i>Add New Artist</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('artists.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Artist Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g. Queen" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="band" {{ old('type') === 'band' ? 'selected' : '' }}>Band</option>
                            <option value="solo" {{ old('type') === 'solo' ? 'selected' : '' }}>Solo / Alone</option>
                        </select>
                        @error('type') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('artists.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Artist</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
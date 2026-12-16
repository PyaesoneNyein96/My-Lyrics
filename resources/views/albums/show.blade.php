@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $album->title }}</h5>
                <a href="{{ route('albums.index') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small">Overview</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Artist:</strong> {{ $album->artist?->name ?? '—' }}</li>
                        <li class="mb-2"><strong>Lyrics:</strong> {{ $album->lyrics_count }}</li>
                        <li class="mb-2"><strong>Created:</strong> {{ $album->created_at->format('M d, Y') }}</li>
                    </ul>
                </div>

                @if ($album->lyrics->count())
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase small">Lyrics</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-center">Published</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($album->lyrics as $lyric)
                                        <tr>
                                            <td>{{ $lyric->title }}</td>
                                            <td class="text-center">
                                                {{ $lyric->is_published
                                                    ? '<span class="badge bg-success">Yes</span>'
                                                    : '<span class="badge bg-secondary">No</span>' }}
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('lyrics.show', $lyric) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('albums.edit', $album) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <form action="{{ route('albums.destroy', $album) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this album?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
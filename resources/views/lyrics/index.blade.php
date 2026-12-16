@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-dark">Lyrics Dashboard</h2>
    <a href="{{ route('lyrics.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Lyric
    </a>
</div>

<!-- Search -->
<form method="GET" action="{{ route('lyrics.index') }}" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by title or content..." value="{{ old('search', $search ?? '') }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        @if ($search)
            <a href="{{ route('lyrics.index') }}" class="btn btn-outline-danger" type="button"><i class="bi bi-x-circle"></i></a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        @if ($lyrics->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Artist</th>
                            <th>Album</th>
                            <th>Category</th>
                            <th class="text-end">Views</th>
                            <th class="text-center">Published</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
    $rowNumber = (($lyrics->currentPage() - 1) * $lyrics->perPage()) + 1;
@endphp
@foreach ($lyrics as $lyric)
                            <tr>
                                <td>{{ $rowNumber++ }}</td>
                                <td>
                                    <strong>{{ $lyric->title }}</strong>
                                    @if (! $lyric->is_published)
                                        <span class="badge bg-warning text-dark ms-2">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $lyric->artist?->name ?? '—' }}</td>
                                <td>{{ $lyric->album?->title ?? '—' }}</td>
                                <td>{{ $lyric->category?->name ?? '—' }}</td>
                                <td class="text-end">{{ $lyric->views }}</td>
                                <td class="text-center">
                                    {{ $lyric->is_published
                                        ? '<span class="badge bg-success">Yes</span>'
                                        : '<span class="badge bg-secondary">No</span>' }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('lyrics.show', $lyric) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('lyrics.edit', $lyric) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('lyrics.destroy', $lyric) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this lyric?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                {{ $lyrics->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-music-note-off display-4 text-muted mb-3"></i>
                <p class="text-muted">No lyrics found. <a href="{{ route('lyrics.create') }}" class="text-decoration-none fw-bold">Add your first lyric</a>.</p>
            </div>
        @endif
    </div>
</div>
@endsection

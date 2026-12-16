@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-dark">Albums</h2>
    <a href="{{ route('albums.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Album
    </a>
</div>

<!-- Search -->
<form method="GET" action="{{ route('albums.index') }}" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by album title..." value="{{ old('search', $search ?? '') }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        @if ($search)
            <a href="{{ route('albums.index') }}" class="btn btn-outline-danger" type="button"><i class="bi bi-x-circle"></i></a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        @if ($albums->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Artist</th>
                            <th class="text-center">Lyrics</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rowNumber = (($albums->currentPage() - 1) * $albums->perPage()) + 1;
                        @endphp
                        @foreach ($albums as $album)
                            <tr>
                                <td>{{ $rowNumber++ }}</td>
                                <td><strong>{{ $album->title }}</strong></td>
                                <td>{{ $album->artist?->name ?? '—' }}</td>
                                <td class="text-center">{{ $album->lyrics_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('albums.show', $album) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('albums.edit', $album) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('albums.destroy', $album) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this album?')">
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
                {{ $albums->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-album display-4 text-muted mb-3"></i>
                <p class="text-muted">No albums found. <a href="{{ route('albums.create') }}" class="text-decoration-none fw-bold">Add your first album</a>.</p>
            </div>
        @endif
    </div>
</div>
@endsection
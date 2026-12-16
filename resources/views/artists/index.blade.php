@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-dark">Artists</h2>
    <a href="{{ route('artists.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Artist
    </a>
</div>

<!-- Search -->
<form method="GET" action="{{ route('artists.index') }}" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by artist name..." value="{{ old('search', $search ?? '') }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        @if ($search)
            <a href="{{ route('artists.index') }}" class="btn btn-outline-danger" type="button"><i class="bi bi-x-circle"></i></a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        @if ($artists->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Albums</th>
                            <th class="text-center">Lyrics</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rowNumber = (($artists->currentPage() - 1) * $artists->perPage()) + 1;
                        @endphp
                        @foreach ($artists as $artist)
                            <tr>
                                <td>{{ $rowNumber++ }}</td>
                                <td><strong>{{ $artist->name }}</strong></td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $artist->typeBadgeColor() }}">
                                        {{ $artist->typeLabel() }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $artist->albums_count }}</td>
                                <td class="text-center">{{ $artist->lyrics_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('artists.show', $artist) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('artists.edit', $artist) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('artists.destroy', $artist) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this artist? This will also delete related albums and lyrics.')">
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
                {{ $artists->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-people display-4 text-muted mb-3"></i>
                <p class="text-muted">No artists found. <a href="{{ route('artists.create') }}" class="text-decoration-none fw-bold">Add your first artist</a>.</p>
            </div>
        @endif
    </div>
</div>
@endsection
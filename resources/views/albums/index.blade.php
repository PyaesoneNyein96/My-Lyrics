@extends('layouts.app')

@section('content')
<div class="app-page-header">
    <h1 class="app-title">Albums</h1>
    <a href="{{ route('albums.create') }}" class="app-button app-button-primary">
        <span aria-hidden="true">+</span> Add Album
    </a>
</div>

<form method="GET" action="{{ route('albums.index') }}" class="mb-5">
    <div class="flex flex-col gap-2 sm:flex-row">
        <input type="search" name="search" class="app-input" placeholder="Search by album title..."
               value="{{ old('search', $search ?? '') }}" aria-label="Search albums">
        <div class="flex gap-2">
            <button class="app-button app-button-outline" type="submit">Search</button>
            @if ($search)
                <a href="{{ route('albums.index') }}" class="app-button app-button-danger-outline">Clear</a>
            @endif
        </div>
    </div>
</form>

<section class="app-card">
    @if ($albums->count())
        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr><th>#</th><th>Title</th><th>Artist</th><th class="text-center">Lyrics</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @php
                        $rowNumber = (($albums->currentPage() - 1) * $albums->perPage()) + 1;
                    @endphp
                    @foreach ($albums as $album)
                        <tr>
                            <td>{{ $rowNumber++ }}</td>
                            <td class="font-semibold">{{ $album->title }}</td>
                            <td>{{ $album->artist?->name ?? '—' }}</td>
                            <td class="text-center">{{ $album->lyrics_count }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('albums.show', $album) }}" class="app-button app-button-sm app-button-outline" aria-label="View album">View</a>
                                    <a href="{{ route('albums.edit', $album) }}" class="app-button app-button-sm app-button-muted" aria-label="Edit album">Edit</a>
                                    <form action="{{ route('albums.destroy', $album) }}" method="POST" onsubmit="return confirm('Delete this album?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="app-button app-button-sm app-button-danger-outline" aria-label="Delete album">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t px-5 py-4" style="border-color: var(--app-border)">
            {{ $albums->links() }}
        </div>
    @else
        <div class="px-5 py-14 text-center">
            <p class="mb-3 text-3xl" aria-hidden="true">◉</p>
            <p class="mb-4" style="color: var(--app-muted)">No albums found.</p>
            <a href="{{ route('albums.create') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Add your first album</a>
        </div>
    @endif
</section>
@endsection

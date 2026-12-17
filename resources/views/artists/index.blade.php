@extends('layouts.app')

@section('content')
<div class="app-page-header">
    <h1 class="app-title">Artists</h1>
    <a href="{{ route('artists.create') }}" class="app-button app-button-primary">
        <span aria-hidden="true">+</span> Add Artist
    </a>
</div>

<form method="GET" action="{{ route('artists.index') }}" class="mb-5">
    <div class="flex flex-col gap-2 sm:flex-row">
        <input type="search" name="search" class="app-input" placeholder="Search by artist name..."
               value="{{ old('search', $search ?? '') }}" aria-label="Search artists">
        <div class="flex gap-2">
            <button class="app-button app-button-outline" type="submit">Search</button>
            @if ($search)
                <a href="{{ route('artists.index') }}" class="app-button app-button-danger-outline">Clear</a>
            @endif
        </div>
    </div>
</form>

<section class="app-card">
    @if ($artists->count())
        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Albums</th>
                        <th class="text-center">Lyrics</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rowNumber = (($artists->currentPage() - 1) * $artists->perPage()) + 1;
                    @endphp
                    @foreach ($artists as $artist)
                        <tr>
                            <td>{{ $rowNumber++ }}</td>
                            <td class="font-semibold">{{ $artist->name }}</td>
                            <td class="text-center">
                                <span class="app-badge {{ $artist->type === 'band' ? 'app-badge-primary' : 'app-badge-muted' }}">
                                    {{ $artist->typeLabel() }}
                                </span>
                            </td>
                            <td class="text-center">{{ $artist->albums_count }}</td>
                            <td class="text-center">{{ $artist->lyrics_count }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('artists.show', $artist) }}" class="app-button app-button-sm app-button-outline" aria-label="View artist">View</a>
                                    <a href="{{ route('artists.edit', $artist) }}" class="app-button app-button-sm app-button-muted" aria-label="Edit artist">Edit</a>
                                    <form action="{{ route('artists.destroy', $artist) }}" method="POST" onsubmit="return confirm('Delete this artist? This will also delete related albums and lyrics.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="app-button app-button-sm app-button-danger-outline" aria-label="Delete artist">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t px-5 py-4" style="border-color: var(--app-border)">
            {{ $artists->links() }}
        </div>
    @else
        <div class="px-5 py-14 text-center">
            <p class="mb-3 text-3xl" aria-hidden="true">♧</p>
            <p class="mb-4" style="color: var(--app-muted)">No artists found.</p>
            <a href="{{ route('artists.create') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Add your first artist</a>
        </div>
    @endif
</section>
@endsection

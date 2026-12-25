@extends('layouts.app')

@section('content')
<div class="app-page-header">
    <h1 class="app-title">Lyrics Dashboard</h1>
    <a href="{{ route('lyrics.create') }}" class="app-button app-button-primary">
        <span aria-hidden="true">+</span> Add New Lyric
    </a>
</div>

<form method="GET" action="{{ route('lyrics.index') }}" class="mb-5">
    <div class="flex flex-col gap-2 sm:flex-row">
        <input type="search" name="search" class="app-input" placeholder="Search by title or content..."
               value="{{ old('search', $search ?? '') }}" aria-label="Search lyrics">
        <div class="flex gap-2">
            <button class="app-button app-button-outline" type="submit">Search</button>
            @if ($search)
                <a href="{{ route('lyrics.index') }}" class="app-button app-button-danger-outline">Clear</a>
            @endif
        </div>
    </div>
</form>

<section class="app-card">
    @if ($lyrics->count())
        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Artist</th>
                        <th>Album</th>
                        <th>Category</th>
                        <th class="text-right">Views</th>
                        <th class="text-center">Published</th>
                        <th class="text-right">Actions</th>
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
                                <span class="font-semibold">{{ $lyric->title }}</span>
                                @unless ($lyric->is_published)
                                    <span class="app-badge app-badge-warning ml-2">Draft</span>
                                @endunless
                            </td>
                            <td>{{ $lyric->artist?->name ?? '—' }}</td>
                            <td>{{ $lyric->album?->title ?? '—' }}</td>
                            <td>{{ $lyric->category?->name ?? '—' }}</td>
                            <td class="text-right">{{ $lyric->views }}</td>
                            <td class="text-center">
                                @if ($lyric->is_published)
                                    <span class="app-badge app-badge-success">Yes</span>
                                @else
                                    <span class="app-badge app-badge-muted">No</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('lyrics.show', $lyric) }}" class="app-button app-button-sm app-button-outline" aria-label="View lyric">View</a>
                                    <a href="{{ route('lyrics.edit', $lyric) }}" class="app-button app-button-sm app-button-muted" aria-label="Edit lyric">Edit</a>
                                    <form action="{{ route('lyrics.destroy', $lyric) }}" method="POST" onsubmit="return confirm('Delete this lyric?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="app-button app-button-sm app-button-danger-outline" aria-label="Delete lyric">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t px-5 py-4" style="border-color: var(--app-border)">
            {{ $lyrics->links() }}
        </div>
    @else
        <div class="px-5 py-14 text-center">
            <p class="mb-3 text-3xl" aria-hidden="true">♫</p>
            <p class="mb-4" style="color: var(--app-muted)">No lyrics found.</p>
            <a href="{{ route('lyrics.create') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Add your first lyric</a>
        </div>
    @endif
</section>
@endsection

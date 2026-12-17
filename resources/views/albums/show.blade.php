@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl">
    <section class="app-card">
        <header class="app-card-header bg-slate-800 text-white">
            <h1 class="text-lg font-semibold">{{ $album->title }}</h1>
            <a href="{{ route('albums.index') }}" class="app-button app-button-sm app-button-light">Back</a>
        </header>
        <div class="app-card-body">
            <section class="mb-7">
                <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide" style="color: var(--app-muted)">Overview</h2>
                <dl class="grid gap-3 sm:grid-cols-3">
                    <div><dt class="font-semibold">Artist</dt><dd>{{ $album->artist?->name ?? '—' }}</dd></div>
                    <div><dt class="font-semibold">Lyrics</dt><dd>{{ $album->lyrics_count }}</dd></div>
                    <div><dt class="font-semibold">Created</dt><dd>{{ $album->created_at->format('M d, Y') }}</dd></div>
                </dl>
            </section>

            @if ($album->lyrics->count())
                <section class="mb-7">
                    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide" style="color: var(--app-muted)">Lyrics</h2>
                    <div class="app-table-wrap">
                        <table class="app-table">
                            <thead><tr><th>Title</th><th class="text-center">Published</th><th class="text-right">Actions</th></tr></thead>
                            <tbody>
                                @foreach ($album->lyrics as $lyric)
                                    <tr>
                                        <td>{{ $lyric->title }}</td>
                                        <td class="text-center">
                                            @if ($lyric->is_published)
                                                <span class="app-badge app-badge-success">Yes</span>
                                            @else
                                                <span class="app-badge app-badge-muted">No</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('lyrics.show', $lyric) }}" class="app-button app-button-sm app-button-outline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            <div class="flex flex-wrap gap-2 border-t pt-5" style="border-color: var(--app-border)">
                <a href="{{ route('albums.edit', $album) }}" class="app-button app-button-warning">Edit</a>
                <form action="{{ route('albums.destroy', $album) }}" method="POST" onsubmit="return confirm('Delete this album?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="app-button app-button-danger">Delete</button>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

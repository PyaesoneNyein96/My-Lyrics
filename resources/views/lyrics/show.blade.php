@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl">
    <section class="app-card">
        <header class="app-card-header bg-slate-800 text-white">
            <h1 class="text-lg font-semibold">{{ $lyric->title }}</h1>
            <a href="{{ route('lyrics.index') }}" class="app-button app-button-sm app-button-light">Back</a>
        </header>
        <div class="app-card-body">
            <div class="mb-6 flex flex-wrap items-center gap-3">
                @if ($lyric->is_published)
                    <span class="app-badge app-badge-success">Published</span>
                @else
                    <span class="app-badge app-badge-muted">Draft</span>
                @endif
                <span class="text-sm" style="color: var(--app-muted)">{{ $lyric->created_at->format('M d, Y') }}</span>
                <span class="app-badge app-badge-primary">{{ $lyric->views }} views</span>
            </div>

            <section class="mb-7">
                <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide" style="color: var(--app-muted)">Details</h2>
                <dl class="grid gap-3 sm:grid-cols-2">
                    <div><dt class="inline font-semibold">Artist:</dt> <dd class="inline">{{ $lyric->artist?->name ?? '—' }}</dd></div>
                    <div><dt class="inline font-semibold">Album:</dt> <dd class="inline">{{ $lyric->album?->title ?? '—' }}</dd></div>
                    <div><dt class="inline font-semibold">Category:</dt> <dd class="inline">{{ $lyric->category?->name ?? '—' }}</dd></div>
                    @if ($lyric->youtube_url)
                        <div>
                            <dt class="inline font-semibold">YouTube:</dt>
                            <dd class="inline"><a href="{{ $lyric->youtube_url }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 underline">{{ $lyric->youtube_url }}</a></dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="mb-7">
                <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide" style="color: var(--app-muted)">Lyrics</h2>
                <div class="min-h-24 rounded-lg border p-4 font-mono text-sm leading-7"
                     style="border-color: var(--app-border); background: var(--app-bg); color: var(--app-text)">
                    {!! $lyric->content ?: '<p>No content available.</p>' !!}
                </div>
            </section>

            <div class="flex flex-wrap gap-2 border-t pt-5" style="border-color: var(--app-border)">
                <a href="{{ route('lyrics.edit', $lyric) }}" class="app-button app-button-warning">Edit</a>
                <form action="{{ route('lyrics.destroy', $lyric) }}" method="POST" onsubmit="return confirm('Delete this lyric?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="app-button app-button-danger">Delete</button>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

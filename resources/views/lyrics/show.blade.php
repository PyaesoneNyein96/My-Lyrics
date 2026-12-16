@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $lyric->title }}</h5>
                <a href="{{ route('lyrics.index') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-{{ $lyric->is_published ? 'success' : 'secondary' }} me-2">
                        {{ $lyric->is_published ? 'Published' : 'Draft' }}
                    </span>
                    <span class="text-muted">{{ $lyric->created_at->format('M d, Y') }}</span>
                    <span class="badge bg-primary ms-2">{{ $lyric->views }} views</span>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small">Details</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Artist:</strong> {{ $lyric->artist?->name ?? '—' }}</li>
                        <li class="mb-2"><strong>Album:</strong> {{ $lyric->album?->title ?? '—' }}</li>
                        <li class="mb-2"><strong>Category:</strong> {{ $lyric->category?->name ?? '—' }}</li>
                        @if ($lyric->youtube_url)
                            <li class="mb-2"><strong>YouTube:</strong>
                                <a href="{{ $lyric->youtube_url }}" target="_blank" class="text-decoration-none">{{ $lyric->youtube_url }}</a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small">Lyrics</h6>
                    <div class="bg-light p-3 rounded border line-numbers" style="white-space: pre-wrap; font-family: ui-monospace, SFMono-Regular, Menlo, monospace;">
                        {{ nl2br(e($lyric->content ?? 'No content available.')) }}
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('lyrics.edit', $lyric) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <form action="{{ route('lyrics.destroy', $lyric) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this lyric?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

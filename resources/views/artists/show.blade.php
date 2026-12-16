@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $artist->name }}</h5>
                <a href="{{ route('artists.index') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small">Overview</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Albums:</strong> {{ $artist->albums_count }}</li>
                        <li class="mb-2"><strong>Lyrics:</strong> {{ $artist->lyrics_count }}</li>
                        <li class="mb-2"><strong>Created:</strong> {{ $artist->created_at->format('M d, Y') }}</li>
                    </ul>
                </div>

                @if ($artist->albums->count())
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase small">Albums</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-center">Lyrics</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($artist->albums as $album)
                                        <tr>
                                            <td>{{ $album->title }}</td>
                                            <td class="text-center">{{ $album->lyrics_count }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('albums.show', $album) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if ($artist->lyrics->count())
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase small">Lyrics</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($artist->lyrics as $lyric)
                                        <tr>
                                            <td>{{ $lyric->title }}</td>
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
                    <a href="{{ route('artists.edit', $artist) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <form action="{{ route('artists.destroy', $artist) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this artist? This will also delete related albums and lyrics.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
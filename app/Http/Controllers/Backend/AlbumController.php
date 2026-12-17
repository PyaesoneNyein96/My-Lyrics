<?php

namespace App\Http\Controllers\Backend;

use App\Models\Album;
use App\Models\Artist;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    /**
     * Display a listing of the albums.
     */
    public function index(Request $request)
    {
        $query = Album::with(['artist'])->withCount('lyrics');

        $search = $request->string('search')->toString();
        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        $albums = $query->latest()->paginate(10)->withQueryString();

        return view('albums.index', compact('albums', 'search'));
    }

    /**
     * Show the form for creating a new album.
     */
    public function create()
    {
        return view('albums.create', [
            'artists' => Artist::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created album in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'nullable|exists:artists,id',
        ]);

        Album::create($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Album created successfully.');
    }

    /**
     * Display the specified album.
     */
    public function show(Album $album)
    {
        $album->load(['artist', 'lyrics'])->loadCount('lyrics');

        return view('albums.show', compact('album'));
    }

    /**
     * Show the form for editing the specified album.
     */
    public function edit(Album $album)
    {
        return view('albums.edit', [
            'album' => $album,
            'artists' => Artist::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified album in storage.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'nullable|exists:artists,id',
        ]);

        $album->update($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Album updated successfully.');
    }

    /**
     * Remove the specified album from storage.
     */
    public function destroy(Album $album)
    {
        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Album deleted successfully.');
    }
}
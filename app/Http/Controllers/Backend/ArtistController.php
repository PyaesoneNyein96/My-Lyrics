<?php

namespace App\Http\Controllers\Backend;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    /**
     * Display a listing of the artists.
     */
    public function index(Request $request)
    {
        $query = Artist::withCount(['albums', 'lyrics']);

        $search = $request->string('search')->toString();
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $artists = $query->latest()->paginate(10)->withQueryString();

        return view('artists.index', compact('artists', 'search'));
    }

    /**
     * Show the form for creating a new artist.
     */
    public function create()
    {
        return view('artists.create');
    }

    /**
     * Store a newly created artist in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:artists,name',
            'type' => 'required|in:band,solo',
        ]);

        Artist::create($validated);

        return redirect()->route('artists.index')
            ->with('success', 'Artist created successfully.');
    }

    /**
     * Display the specified artist.
     */
    public function show(Artist $artist)
    {
        $artist->load([
            'albums' => fn ($query) => $query->withCount('lyrics'),
            'lyrics',
        ])->loadCount(['albums', 'lyrics']);

        return view('artists.show', compact('artist'));
    }

    /**
     * Show the form for editing the specified artist.
     */
    public function edit(Artist $artist)
    {
        return view('artists.edit', compact('artist'));
    }

    /**
     * Update the specified artist in storage.
     */
    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:artists,name,'.$artist->id,
            'type' => 'required|in:band,solo',
        ]);

        $artist->update($validated);

        return redirect()->route('artists.index')
            ->with('success', 'Artist updated successfully.');
    }

    /**
     * Remove the specified artist from storage.
     */
    public function destroy(Artist $artist)
    {
        $artist->delete();

        return redirect()->route('artists.index')
            ->with('success', 'Artist deleted successfully.');
    }
}
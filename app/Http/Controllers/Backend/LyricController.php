<?php

namespace App\Http\Controllers\Backend;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Category;
use App\Models\Lyric;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LyricController extends Controller
{
    /**
     * Display a listing of the lyrics.
     */
    public function index(Request $request)
    {
        $query = Lyric::with(['artist', 'album', 'category']);

        $search = $request->string('search')->toString();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $lyrics = $query->latest()->paginate(10)->withQueryString();

        return view('lyrics.index', compact('lyrics', 'search'));
    }

    /**
     * Show the form for creating a new lyric.
     */
    public function create()
    {
        return view('lyrics.create', [
            'artists' => Artist::orderBy('name')->get(),
            'albums' => Album::orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created lyric in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:lyrics,slug',
            'content' => 'nullable|string',
            'artist_id' => 'nullable|exists:artists,id',
            'album_id' => 'nullable|exists:albums,id',
            'category_id' => 'nullable|exists:categories,id',
            'youtube_url' => 'nullable|url|max:255',
            'is_published' => 'boolean',
            'views' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        Lyric::create($validated);

        return redirect()->route('lyrics.index')
            ->with('success', 'Lyric created successfully.');
    }

    /**
     * Display the specified lyric.
     */
    public function show(Lyric $lyric)
    {
        $lyric->load(['artist', 'album', 'category']);

        return view('lyrics.show', compact('lyric'));
    }

    /**
     * Show the form for editing the specified lyric.
     */
    public function edit(Lyric $lyric)
    {
        return view('lyrics.edit', [
            'lyric' => $lyric,
            'artists' => Artist::orderBy('name')->get(),
            'albums' => Album::orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified lyric in storage.
     */
    public function update(Request $request, Lyric $lyric)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:lyrics,slug,'.$lyric->id,
            'content' => 'nullable|string',
            'artist_id' => 'nullable|exists:artists,id',
            'album_id' => 'nullable|exists:albums,id',
            'category_id' => 'nullable|exists:categories,id',
            'youtube_url' => 'nullable|url|max:255',
            'is_published' => 'boolean',
            'views' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        $lyric->update($validated);

        return redirect()->route('lyrics.index')
            ->with('success', 'Lyric updated successfully.');
    }

    /**
     * Remove the specified lyric from storage.
     */
    public function destroy(Lyric $lyric)
    {
        $lyric->delete();

        return redirect()->route('lyrics.index')
            ->with('success', 'Lyric deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index()
    {
        return response()->json(Song::orderBy('title')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'key'    => 'nullable|string|max:10',
            'notes'  => 'nullable|string',
        ]);

        $song = Song::create($validated);
        return response()->json($song, 201);
    }

    public function show(Song $song)
    {
        return response()->json($song->load('services'));
    }

    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title'  => 'sometimes|string|max:255',
            'artist' => 'nullable|string|max:255',
            'key'    => 'nullable|string|max:10',
            'notes'  => 'nullable|string',
        ]);

        $song->update($validated);
        return response()->json($song);
    }

    public function destroy(Song $song)
    {
        $song->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function attachToService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'song_id'    => 'required|exists:songs,id',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $service->songs()->syncWithoutDetaching([
            $validated['song_id'] => ['sort_order' => $validated['sort_order'] ?? 0],
        ]);

        return response()->json(['message' => 'Song added to service']);
    }
}

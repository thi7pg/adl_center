<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\Member;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index()
    {
        return response()->json(Instrument::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $instrument = Instrument::create($validated);
        return response()->json($instrument, 201);
    }

    public function show(Instrument $instrument)
    {
        return response()->json($instrument);
    }

    public function update(Request $request, Instrument $instrument)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $instrument->update($validated);
        return response()->json($instrument);
    }

    public function destroy(Instrument $instrument)
    {
        $instrument->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    // Attach instrument to a member
    public function attachToMember(Request $request, Member $member)
    {
        $request->validate([
            'instrument_id' => 'required|exists:instruments,id',
        ]);

        $member->instruments()->syncWithoutDetaching([$request->instrument_id]);
        return response()->json(['message' => 'Instrument attached to member']);
    }
}

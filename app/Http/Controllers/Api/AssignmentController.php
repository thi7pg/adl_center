<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        return response()->json(Assignment::with(['member', 'service'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'  => 'required|exists:members,id',
            'service_id' => 'required|exists:services,id',
            'role'       => 'nullable|string|max:100',
        ]);

        $assignment = Assignment::create($validated);
        return response()->json($assignment->load(['member', 'service']), 201);
    }

    public function show(Assignment $assignment)
    {
        return response()->json($assignment->load(['member', 'service']));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'member_id'  => 'sometimes|exists:members,id',
            'service_id' => 'sometimes|exists:services,id',
            'role'       => 'nullable|string|max:100',
        ]);

        $assignment->update($validated);
        return response()->json($assignment->load(['member', 'service']));
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}

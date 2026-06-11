<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return response()->json(Attendance::with(['member', 'service'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'  => 'required|exists:members,id',
            'service_id' => 'required|exists:services,id',
            'attended'   => 'required|boolean',
        ]);

        $attendance = Attendance::updateOrCreate(
            ['member_id' => $validated['member_id'], 'service_id' => $validated['service_id']],
            ['attended'  => $validated['attended']]
        );

        return response()->json($attendance->load(['member', 'service']), 201);
    }

    public function show(Attendance $attendance)
    {
        return response()->json($attendance->load(['member', 'service']));
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}

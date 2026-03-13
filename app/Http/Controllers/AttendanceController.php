<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function markAttendance(Request $request)
    {
        $participantId = $request->input('participant_id');
        $participant = Participant::where('participant_id', $participantId)->first();

        if (!$participant) {
            return response()->json([
                'success' => false,
                'message' => 'Participant not found'
            ]);
        }

        if ($participant->is_attended) {
            return response()->json([
                'success' => true,
                'message' => 'Already checked in',
                'name' => $participant->name
            ]);
        }

        $participant->is_attended = true;
        $participant->save();

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'name' => $participant->name
        ]);
    }
}

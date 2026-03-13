<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index()
    {
        return view('certificate.search');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $participant = Participant::where('email', $query)
            ->orWhere('participant_id', $query)
            ->first();

        return view('certificate.search', compact('participant'));
    }

    public function download(Participant $participant)
    {
        if (!$participant->is_attended) {
            return redirect()->back()->with('error', 'Attendance required to download certificate.');
        }

        $pdf = Pdf::loadView('certificate.pdf', compact('participant'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('ICST2026_Certificate_' . $participant->participant_id . '.pdf');
    }
}

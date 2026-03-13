<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationConfirmationMail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email',
            'phone' => 'required|string|max:20',
            'institution' => 'required|string|max:255',
        ]);

        // Generate a simple unique ID
        $count = Participant::count() + 1;
        $participantId = 'ICST26-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $participant = Participant::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'institution' => $validated['institution'],
            'participant_id' => $participantId,
        ]);

        // Send confirmation email
        Mail::to($participant->email)->send(new RegistrationConfirmationMail($participant));

        return redirect()->route('register.success', $participant->id);
    }

    public function success(Participant $participant)
    {
        return view('success', compact('participant'));
    }

    public function downloadQr(Participant $participant)
    {
        $qrCode = QrCode::size(500)->generate($participant->participant_id);
        
        // Sanitize name for filename
        $safeName = str_replace(' ', '_', $participant->name);
        $safeName = preg_replace('/[^A-Za-z0-9\_]/', '', $safeName);
        
        // Format: Nama_Peserta_ID.svg
        $filename = $safeName . "_" . $participant->participant_id . ".svg";

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}

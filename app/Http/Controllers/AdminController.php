<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $participants = Participant::orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('participants'));
    }

    public function scan()
    {
        return view('admin.scan');
    }
}

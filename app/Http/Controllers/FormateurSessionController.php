<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use Illuminate\Support\Facades\Auth;

class FormateurSessionController extends Controller
{
    public function index()
    {
        $sessions = TrainingSession::with(['formation'])
            ->where('formateur_id', Auth::id())
            ->orderBy('starts_at')
            ->get();

        return view('formateur.sessions.index', compact('sessions'));
    }
}

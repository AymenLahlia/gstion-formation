<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class ParticipantEnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['formation', 'trainingSession.formateur'])
            ->where('participant_id', Auth::id())
            ->latest('enrolled_at')
            ->get();

        return view('participant.enrollments.index', compact('enrollments'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Category;
use App\Models\Formation;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function superAdmin()
    {
        return view('super_admin.dashboard', [
            'usersCount' => User::count(),
            'adminsCount' => User::role('admin')->count(),
            'formateursCount' => User::role('formateur')->count(),
            'participantsCount' => User::role('participant')->count(),
            'categoriesCount' => Category::count(),
            'formationsCount' => Formation::count(),
            'activeUsersCount' => User::where('is_active', true)->count(),
            'publishedFormationsCount' => Formation::where('status', 'published')->count(),
            'upcomingSessionsCount' => TrainingSession::upcoming()->count(),
            'enrollmentsCount' => Enrollment::count(),
            'recentUsers' => User::latest()->take(5)->get(),
            'recentFormations' => Formation::with('category')->latest()->take(5)->get(),
            'upcomingSessions' => TrainingSession::with(['formation', 'formateur'])->upcoming()->take(5)->get(),
        ]);
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'formateursCount' => User::role('formateur')->count(),
            'participantsCount' => User::role('participant')->count(),
            'categoriesCount' => Category::count(),
            'formationsCount' => Formation::count(),
            'publishedFormationsCount' => Formation::where('status', 'published')->count(),
            'upcomingSessionsCount' => TrainingSession::upcoming()->count(),
            'enrollmentsCount' => Enrollment::count(),
            'recentFormations' => Formation::with('category')->latest()->take(5)->get(),
            'recentEnrollments' => Enrollment::with(['formation', 'participant', 'trainingSession.formateur'])
                ->latest('enrolled_at')
                ->take(5)
                ->get(),
            'upcomingSessions' => TrainingSession::with(['formation', 'formateur'])->upcoming()->take(5)->get(),
        ]);
    }

    public function formateur()
    {
        $user = Auth::user();

        $sessions = TrainingSession::with(['formation'])
            ->where('formateur_id', $user->id)
            ->orderBy('starts_at')
            ->get();

        $enrollments = Enrollment::with(['formation', 'participant', 'trainingSession'])
            ->whereHas('trainingSession', fn ($query) => $query->where('formateur_id', $user->id))
            ->latest('enrolled_at')
            ->get();

        return view('formateur.dashboard', [
            'formationsCount' => $sessions->pluck('formation_id')->unique()->count(),
            'participantsCount' => $enrollments->pluck('participant_id')->unique()->count(),
            'completedSessionsCount' => $sessions->where('status', 'completed')->count(),
            'upcomingSession' => $sessions->first(fn (TrainingSession $session) => $session->starts_at?->isFuture()),
            'sessions' => $sessions->take(5),
            'enrollments' => $enrollments->take(5),
            'averageProgress' => (int) round($enrollments->avg('progress_percent') ?? 0),
        ]);
    }

    public function participant()
    {
        $user = Auth::user();

        $enrollments = Enrollment::with(['formation', 'trainingSession.formateur'])
            ->where('participant_id', $user->id)
            ->orderByDesc('enrolled_at')
            ->get();

        return view('participant.dashboard', [
            'formationsCount' => $enrollments->count(),
            'completedCount' => $enrollments->where('status', 'completed')->count(),
            'averageProgress' => (int) round($enrollments->avg('progress_percent') ?? 0),
            'nextSession' => $enrollments->first(function (Enrollment $enrollment) {
                return $enrollment->trainingSession?->starts_at?->isFuture();
            })?->trainingSession,
            'enrollments' => $enrollments->take(6),
        ]);
    }
}

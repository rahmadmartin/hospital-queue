<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $patient = $user->patient;

        // Check if patient exists
        if (!$patient) {
            return redirect()->route('register')->with('error', 'Data pasien tidak ditemukan. Silakan registrasi ulang.');
        }

        // Get current active queue
        $activeQueue = Queue::where('patient_id', $patient->id)
            ->whereIn('status', ['waiting', 'in_service'])
            ->first();

        // Get past queues (history)
        $queueHistory = Queue::where('patient_id', $patient->id)
            ->whereIn('status', ['completed', 'no_show', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get statistics
        $stats = [
            'total_visits' => Queue::where('patient_id', $patient->id)
                ->where('status', 'completed')
                ->count(),
            'no_show_count' => Queue::where('patient_id', $patient->id)
                ->where('status', 'no_show')
                ->count()
        ];

        // Get unread notifications
        $notifications = Notification::where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact('patient', 'activeQueue', 'queueHistory', 'stats', 'notifications'));
    }
}

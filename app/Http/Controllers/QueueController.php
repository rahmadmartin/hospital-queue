<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    public function create()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            return redirect()->route('register')->with('error', 'Data pasien tidak ditemukan.');
        }

        $departments = Department::where('is_active', true)->get();
        return view('queue.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'doctor_id' => 'required|exists:doctors,id',
            'complaint' => 'required|string|max:500',
            'visit_type' => 'required|in:urgent,regular'
        ]);

        $patient = Auth::user()->patient;

        if (!$patient) {
            return redirect()->route('register')->with('error', 'Data pasien tidak ditemukan.');
        }

        $activeQueue = Queue::where('patient_id', $patient->id)
            ->whereIn('status', ['waiting', 'in_service'])
            ->first();

        if ($activeQueue) {
            return back()->with('error', 'Anda sudah memiliki antrian aktif');
        }

        $ticketNumber = $this->generateTicketNumber($request->department_id);

        $queue = Queue::create([
            'patient_id' => $patient->id,
            'department_id' => $request->department_id,
            'doctor_id' => $request->doctor_id,
            'ticket_number' => $ticketNumber,
            'status' => 'waiting',
            'visit_type' => $request->visit_type,
            'complaint' => $request->complaint,
            'estimated_wait_time' => $this->calculateEstimatedWaitTime($request->department_id)
        ]);

        $department = Department::find($request->department_id);
        $doctor = Doctor::find($request->doctor_id);

        Notification::create([
            'patient_id' => $patient->id,
            'queue_id' => $queue->id,
            'type' => 'in_app',
            'title' => 'Antrian Dibuat',
            'message' => "Antrian Anda: {$ticketNumber} di {$department->name} bersama {$doctor->name}. Keluhan: {$request->complaint}",
            'status' => 'sent'
        ]);

        return redirect()->route('queues.show', $queue)->with('success', 'Antrian berhasil dibuat!');
    }

    public function show(Queue $queue)
    {
        if ($queue->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        return view('queue.show', compact('queue'));
    }

    public function edit(Queue $queue)
    {
        if ($queue->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        if ($queue->status !== 'waiting') {
            return back()->with('error', 'Hanya antrian yang menunggu yang bisa diubah');
        }

        $departments = Department::where('is_active', true)->get();
        $selectedDoctors = Doctor::where('department_id', $queue->department_id)->get();

        return view('queue.edit', compact('queue', 'departments', 'selectedDoctors'));
    }

    public function update(Request $request, Queue $queue)
    {
        if ($queue->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        if ($queue->status !== 'waiting') {
            return back()->with('error', 'Hanya antrian yang menunggu yang bisa diubah');
        }

        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'complaint' => 'required|string|max:500',
            'visit_type' => 'required|in:urgent,regular'
        ]);

        $queue->update([
            'doctor_id' => $request->doctor_id,
            'complaint' => $request->complaint,
            'visit_type' => $request->visit_type,
            'estimated_wait_time' => $this->calculateEstimatedWaitTime($queue->department_id)
        ]);

        return redirect()->route('queues.show', $queue)->with('success', 'Antrian berhasil diperbarui!');
    }

    public function cancel(Queue $queue)
    {
        if ($queue->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        if ($queue->status !== 'waiting') {
            return back()->with('error', 'Antrian tidak bisa dibatalkan');
        }

        $queue->update([
            'status' => 'cancelled',
            'cancelled_at' => now()
        ]);

        return redirect()->route('dashboard')->with('success', 'Antrian berhasil dibatalkan');
    }

    public function getStatus(Queue $queue)
    {
        if ($queue->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        $position = Queue::where('department_id', $queue->department_id)
            ->where('status', 'waiting')
            ->where('created_at', '<', $queue->created_at)
            ->count() + 1;

        return response()->json([
            'id' => $queue->id,
            'ticket_number' => $queue->ticket_number,
            'status' => $queue->status,
            'position' => $position,
            'estimated_wait_time' => $queue->estimated_wait_time,
            'department' => $queue->department->name,
            'doctor' => $queue->doctor?->name ?? 'N/A',
            'complaint' => $queue->complaint,
            'created_at' => $queue->created_at->toIso8601String()
        ]);
    }

    private function generateTicketNumber($departmentId)
    {
        $department = Department::find($departmentId);
        $today = now()->format('Y-m-d');

        $lastQueue = Queue::where('department_id', $departmentId)
            ->whereDate('created_at', $today)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastQueue ? intval(substr($lastQueue->ticket_number, -3)) + 1 : 1;
        $deptCode = strtoupper(substr($department->name, 0, 3));

        return $deptCode . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    private function calculateEstimatedWaitTime($departmentId)
    {
        return rand(5, 30);
    }
}

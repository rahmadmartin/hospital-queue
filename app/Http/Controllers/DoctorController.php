<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function getByDepartment($departmentId)
    {
        $doctors = Doctor::where('department_id', $departmentId)
            ->where('is_available', true)
            ->get(['id', 'name', 'specialization']);

        return response()->json($doctors);
    }

    public function getById($doctorId)
    {
        $doctor = Doctor::find($doctorId);

        if (!$doctor) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        return response()->json($doctor);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $totalDoctors = Doctor::count();
        $totalAppointments = Appointment::count();
        $totalMedicalRecords = MedicalRecord::count();
        
        $todayAppointments = Appointment::whereDate('appointment_date', today())
            ->with(['patient', 'doctor'])
            ->get();
        
        $recentPatients = Patient::latest()->take(5)->get();
        $recentAppointments = Appointment::latest()->take(5)->with(['patient', 'doctor'])->get();
        
        return view('admin.dashboard', compact(
            'totalPatients',
            'totalDoctors',
            'totalAppointments',
            'totalMedicalRecords',
            'todayAppointments',
            'recentPatients',
            'recentAppointments'
        ));
    }
}
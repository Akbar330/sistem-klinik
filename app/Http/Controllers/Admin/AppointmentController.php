<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor']);
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('appointment_date', $request->date);
        }
        
        // Search by patient name
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('patient', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        $appointments = $query->latest()->paginate(10);
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
        
        return view('admin.appointments.index', compact('appointments', 'statuses'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('admin.appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'complaint' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);
        
        Appointment::create($request->all());
        
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Janji temu berhasil ditambahkan');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('admin.appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'complaint' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);
        
        $appointment->update($request->all());
        
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Janji temu berhasil diupdate');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Janji temu berhasil dihapus');
    }
    
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed'
        ]);
        
        $appointment->update(['status' => $request->status]);
        
        return response()->json(['success' => true]);
    }
}
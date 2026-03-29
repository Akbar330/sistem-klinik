<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicalRecord::with(['patient', 'doctor', 'appointment']);
        
        // Search by patient name
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('patient', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('record_date', $request->date);
        }
        
        $medicalRecords = $query->latest()->paginate(10);
        
        return view('admin.medical-records.index', compact('medicalRecords'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $appointments = Appointment::where('status', 'completed')->get();
        return view('admin.medical-records.create', compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'prescription' => 'nullable|string',
            'record_date' => 'required|date',
        ]);
        
        MedicalRecord::create($request->all());
        
        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Rekam medis berhasil ditambahkan');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor', 'appointment']);
        return view('admin.medical-records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $appointments = Appointment::where('status', 'completed')->get();
        return view('admin.medical-records.edit', compact('medicalRecord', 'patients', 'doctors', 'appointments'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'prescription' => 'nullable|string',
            'record_date' => 'required|date',
        ]);
        
        $medicalRecord->update($request->all());
        
        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Rekam medis berhasil diupdate');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Rekam medis berhasil dihapus');
    }
    
    public function print(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor', 'appointment']);
        return view('admin.medical-records.print', compact('medicalRecord'));
    }
}
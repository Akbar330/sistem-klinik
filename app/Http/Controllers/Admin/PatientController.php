<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('medical_record_number', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by gender
        if ($request->has('gender') && $request->gender != '') {
            $query->where('gender', $request->gender);
        }
        
        $patients = $query->latest()->paginate(10);
        
        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:L,P',
        ], [
            'name.required' => 'Nama pasien wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'phone.required' => 'Nomor telepon wajib diisi',
            'address.required' => 'Alamat wajib diisi',
            'birth_date.required' => 'Tanggal lahir wajib diisi',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini',
            'gender.required' => 'Jenis kelamin wajib dipilih',
        ]);

        // Generate Medical Record Number
        $year = date('Y');
        $month = date('m');
        $lastPatient = Patient::whereYear('created_at', $year)
                              ->whereMonth('created_at', $month)
                              ->count();
        $sequence = str_pad($lastPatient + 1, 4, '0', STR_PAD_LEFT);
        $medicalRecordNumber = "RM{$year}{$month}{$sequence}";

        $patient = Patient::create(array_merge($request->all(), [
            'medical_record_number' => $medicalRecordNumber
        ]));

        return redirect()->route('admin.patients.show', $patient)
            ->with('success', 'Pasien berhasil ditambahkan. Nomor Rekam Medis: ' . $medicalRecordNumber);
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments' => function($query) {
            $query->with(['doctor'])->latest()->limit(10);
        }, 'medicalRecords' => function($query) {
            $query->with(['doctor'])->latest()->limit(10);
        }]);
        
        $totalAppointments = $patient->appointments()->count();
        $completedAppointments = $patient->appointments()->where('status', 'completed')->count();
        $pendingAppointments = $patient->appointments()->where('status', 'pending')->count();
        
        return view('admin.patients.show', compact('patient', 'totalAppointments', 'completedAppointments', 'pendingAppointments'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:L,P',
        ], [
            'name.required' => 'Nama pasien wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'phone.required' => 'Nomor telepon wajib diisi',
            'address.required' => 'Alamat wajib diisi',
            'birth_date.required' => 'Tanggal lahir wajib diisi',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini',
            'gender.required' => 'Jenis kelamin wajib dipilih',
        ]);

        $patient->update($request->all());

        return redirect()->route('admin.patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui');
    }

    public function destroy(Patient $patient)
    {
        // Check if patient has appointments or medical records
        if ($patient->appointments()->count() > 0 || $patient->medicalRecords()->count() > 0) {
            return redirect()->route('admin.patients.index')
                ->with('error', 'Pasien tidak dapat dihapus karena memiliki riwayat janji temu atau rekam medis');
        }
        
        $patient->delete();
        
        return redirect()->route('admin.patients.index')
            ->with('success', 'Pasien berhasil dihapus');
    }
    
    public function print(Patient $patient)
    {
        $patient->load(['appointments' => function($query) {
            $query->with(['doctor'])->latest()->limit(20);
        }, 'medicalRecords' => function($query) {
            $query->with(['doctor'])->latest()->limit(20);
        }]);
        
        return view('admin.patients.print', compact('patient'));
    }
}
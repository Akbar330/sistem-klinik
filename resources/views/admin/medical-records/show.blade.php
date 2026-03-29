@extends('layouts.admin')

@section('title', 'Detail Rekam Medis')
@section('header', 'Detail Rekam Medis')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold">Rekam Medis</h2>
                <p class="text-gray-600">No. RM: {{ $medicalRecord->patient->medical_record_number }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.medical-records.print', $medicalRecord) }}" target="_blank" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print
                </a>
                <a href="{{ route('admin.medical-records.edit', $medicalRecord) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                    Edit
                </a>
                <a href="{{ route('admin.medical-records.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Kembali
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold text-lg mb-4">Informasi Pasien</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-500">Nama Lengkap</label>
                        <p class="font-medium">{{ $medicalRecord->patient->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">No. Rekam Medis</label>
                        <p class="font-medium">{{ $medicalRecord->patient->medical_record_number }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Tanggal Lahir</label>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($medicalRecord->patient->birth_date)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Jenis Kelamin</label>
                        <p class="font-medium">{{ $medicalRecord->patient->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Telepon</label>
                        <p class="font-medium">{{ $medicalRecord->patient->phone }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Alamat</label>
                        <p class="font-medium">{{ $medicalRecord->patient->address }}</p>
                    </div>
                </div>
            </div>
            
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold text-lg mb-4">Informasi Kunjungan</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-500">Tanggal Kunjungan</label>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($medicalRecord->record_date)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Dokter Pemeriksa</label>
                        <p class="font-medium">{{ $medicalRecord->doctor->name }}</p>
                        <p class="text-sm text-gray-500">{{ $medicalRecord->doctor->specialization }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Janji Temu</label>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($medicalRecord->appointment->appointment_date)->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Keluhan</label>
                        <p class="font-medium">{{ $medicalRecord->appointment->complaint ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-6 border rounded-lg p-4">
            <h3 class="font-semibold text-lg mb-4">Hasil Pemeriksaan</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-sm text-gray-500 font-semibold">Diagnosis</label>
                    <div class="mt-1 p-3 bg-gray-50 rounded">
                        <p class="whitespace-pre-line">{{ $medicalRecord->diagnosis }}</p>
                    </div>
                </div>
                
                <div>
                    <label class="text-sm text-gray-500 font-semibold">Penanganan / Tindakan</label>
                    <div class="mt-1 p-3 bg-gray-50 rounded">
                        <p class="whitespace-pre-line">{{ $medicalRecord->treatment }}</p>
                    </div>
                </div>
                
                @if($medicalRecord->prescription)
                <div>
                    <label class="text-sm text-gray-500 font-semibold">Resep Obat</label>
                    <div class="mt-1 p-3 bg-gray-50 rounded">
                        <p class="whitespace-pre-line">{{ $medicalRecord->prescription }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
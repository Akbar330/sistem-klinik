@extends('layouts.admin')

@section('title', 'Detail Pasien - ' . $patient->name)
@section('header', 'Detail Pasien')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="flex items-center space-x-4">
                    <div class="h-20 w-20 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                        <span class="text-3xl text-white font-bold">{{ strtoupper(substr($patient->name, 0, 2)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $patient->name }}</h2>
                        <p class="text-gray-600">No. RM: <span class="font-mono font-semibold">{{ $patient->medical_record_number }}</span></p>
                        <p class="text-sm text-gray-500 mt-1">Terdaftar: {{ $patient->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="flex space-x-2 mt-4 md:mt-0">
                    <a href="{{ route('admin.patients.edit', $patient) }}" 
                       class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('admin.patients.print', $patient) }}" 
                       target="_blank"
                       class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print
                    </a>
                    <a href="{{ route('admin.patients.index') }}" 
                       class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Kunjungan</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $totalAppointments }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Kunjungan Selesai</p>
                    <p class="text-2xl font-bold text-green-600">{{ $completedAppointments }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Kunjungan Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $pendingAppointments }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Pasien -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b px-6 py-4">
            <h3 class="text-lg font-semibold">Informasi Pribadi</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm text-gray-500">Nama Lengkap</label>
                    <p class="font-medium text-gray-900">{{ $patient->name }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Email</label>
                    <p class="font-medium text-gray-900">{{ $patient->email }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Nomor Telepon</label>
                    <p class="font-medium text-gray-900">{{ $patient->phone }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Jenis Kelamin</label>
                    <p class="font-medium text-gray-900">
                        <span class="px-2 py-1 rounded-full text-xs {{ $patient->gender == 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                            {{ $patient->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Tanggal Lahir</label>
                    <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($patient->birth_date)->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Usia</label>
                    <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($patient->birth_date)->age }} tahun</p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-500">Alamat Lengkap</label>
                    <p class="font-medium text-gray-900">{{ $patient->address }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Riwayat Janji Temu -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b px-6 py-4 flex justify-between items-center">
            <h3 class="text-lg font-semibold">Riwayat Janji Temu</h3>
            <a href="{{ route('admin.appointments.create') }}?patient_id={{ $patient->id }}" 
               class="text-blue-600 hover:text-blue-800 text-sm">
                + Buat Janji Temu
            </a>
        </div>
        <div class="p-6">
            @if($patient->appointments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Tanggal</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Dokter</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Spesialisasi</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Keluhan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($patient->appointments as $appointment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $appointment->doctor->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $appointment->doctor->specialization }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @if($appointment->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($appointment->status == 'confirmed') bg-green-100 text-green-800
                                        @elseif($appointment->status == 'cancelled') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm max-w-xs truncate">{{ $appointment->complaint ?: '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($patient->appointments->count() > 10)
                    <div class="mt-4 text-center">
                        <a href="#" class="text-blue-600 hover:text-blue-800">Lihat semua riwayat</a>
                    </div>
                @endif
            @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat janji temu</p>
            @endif
        </div>
    </div>
    
    <!-- Riwayat Rekam Medis -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b px-6 py-4 flex justify-between items-center">
            <h3 class="text-lg font-semibold">Riwayat Rekam Medis</h3>
            <a href="{{ route('admin.medical-records.create') }}?patient_id={{ $patient->id }}" 
               class="text-blue-600 hover:text-blue-800 text-sm">
                + Tambah Rekam Medis
            </a>
        </div>
        <div class="p-6">
            @if($patient->medicalRecords->count() > 0)
                <div class="space-y-4">
                    @foreach($patient->medicalRecords as $record)
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($record->record_date)->format('d F Y') }}</p>
                                <p class="text-sm text-gray-600">Dokter: {{ $record->doctor->name }}</p>
                            </div>
                            <a href="{{ route('admin.medical-records.show', $record) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                Lihat Detail →
                            </a>
                        </div>
                        <div class="mt-2">
                            <p class="text-sm text-gray-700"><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>
                            <p class="text-sm text-gray-700 mt-1"><strong>Penanganan:</strong> {{ Str::limit($record->treatment, 100) }}</p>
                            @if($record->prescription)
                                <p class="text-sm text-gray-700 mt-1"><strong>Resep:</strong> {{ Str::limit($record->prescription, 100) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($patient->medicalRecords->count() > 10)
                    <div class="mt-4 text-center">
                        <a href="#" class="text-blue-600 hover:text-blue-800">Lihat semua rekam medis</a>
                    </div>
                @endif
            @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat rekam medis</p>
            @endif
        </div>
    </div>
</div>
@endsection
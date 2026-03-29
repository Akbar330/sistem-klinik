@extends('layouts.admin')

@section('title', 'Detail Dokter')
@section('header', 'Detail Dokter')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-start mb-6">
            <div class="flex items-center">
                <div class="h-20 w-20 rounded-full bg-blue-100 flex items-center justify-center">
                    <span class="text-2xl text-blue-600 font-bold">{{ substr($doctor->name, 0, 2) }}</span>
                </div>
                <div class="ml-4">
                    <h2 class="text-2xl font-bold">{{ $doctor->name }}</h2>
                    <p class="text-gray-600">{{ $doctor->specialization }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                    Edit
                </a>
                <a href="{{ route('admin.doctors.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Kembali
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold text-lg mb-4">Informasi Kontak</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-500">Email</label>
                        <p class="font-medium">{{ $doctor->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Telepon</label>
                        <p class="font-medium">{{ $doctor->phone }}</p>
                    </div>
                </div>
            </div>
            
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold text-lg mb-4">Jadwal Praktek</h3>
                @if($doctor->schedule)
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="whitespace-pre-line">{{ $doctor->schedule }}</p>
                    </div>
                @else
                    <p class="text-gray-500">Belum ada jadwal praktek</p>
                @endif
            </div>
        </div>
        
        <div class="mt-6 border rounded-lg p-4">
            <h3 class="font-semibold text-lg mb-4">Riwayat Janji Temu</h3>
            @if($doctor->appointments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Pasien</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">Keluhan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($doctor->appointments()->latest()->take(5)->get() as $appointment)
                            <tr>
                                <td class="px-4 py-2">{{ $appointment->appointment_date->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2">{{ $appointment->patient->name }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @if($appointment->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($appointment->status == 'confirmed') bg-green-100 text-green-800
                                        @elseif($appointment->status == 'cancelled') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2">{{ Str::limit($appointment->complaint, 50) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">Belum ada riwayat janji temu</p>
            @endif
        </div>
    </div>
</div>
@endsection
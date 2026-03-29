@extends('layouts.admin')

@section('title', 'Edit Dokter')
@section('header', 'Edit Data Dokter')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Spesialisasi *</label>
                    <select name="specialization" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('specialization') border-red-500 @enderror">
                        <option value="">Pilih Spesialisasi</option>
                        <option value="Umum" {{ old('specialization', $doctor->specialization) == 'Umum' ? 'selected' : '' }}>Dokter Umum</option>
                        <option value="Anak" {{ old('specialization', $doctor->specialization) == 'Anak' ? 'selected' : '' }}>Dokter Anak</option>
                        <option value="Gigi" {{ old('specialization', $doctor->specialization) == 'Gigi' ? 'selected' : '' }}>Dokter Gigi</option>
                        <option value="Kandungan" {{ old('specialization', $doctor->specialization) == 'Kandungan' ? 'selected' : '' }}>Dokter Kandungan</option>
                        <option value="Jantung" {{ old('specialization', $doctor->specialization) == 'Jantung' ? 'selected' : '' }}>Dokter Jantung</option>
                        <option value="Saraf" {{ old('specialization', $doctor->specialization) == 'Saraf' ? 'selected' : '' }}>Dokter Saraf</option>
                        <option value="Mata" {{ old('specialization', $doctor->specialization) == 'Mata' ? 'selected' : '' }}>Dokter Mata</option>
                        <option value="Kulit" {{ old('specialization', $doctor->specialization) == 'Kulit' ? 'selected' : '' }}>Dokter Kulit</option>
                    </select>
                    @error('specialization')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $doctor->email) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                    <input type="tel" name="phone" value="{{ old('phone', $doctor->phone) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jadwal Praktek</label>
                    <textarea name="schedule" rows="3"
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('schedule') border-red-500 @enderror">{{ old('schedule', $doctor->schedule) }}</textarea>
                    @error('schedule')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.doctors.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
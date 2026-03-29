<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - {{ $patient->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .clinic-address {
            font-size: 11px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
            color: #2c3e50;
        }
        
        .patient-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-row {
            margin-bottom: 12px;
            display: flex;
            border-bottom: 1px dashed #eee;
            padding-bottom: 8px;
        }
        
        .label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        
        .value {
            flex: 1;
            color: #333;
        }
        
        .section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            background-color: #f8f9fa;
            padding: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 10px;
            }
            .patient-card {
                border: 1px solid #ccc;
            }
        }
        
        .print-btn {
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-btn:hover {
            background: #2980b9;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .badge-male {
            background-color: #3498db;
            color: white;
        }
        
        .badge-female {
            background-color: #e84393;
            color: white;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" class="print-btn">
            🖨️ Cetak / Print
        </button>
        <button onclick="window.close()" class="print-btn" style="background: #e74c3c; margin-left: 10px;">
            ✖ Tutup
        </button>
    </div>
    
    <div class="header">
        <div class="clinic-name">KLINIK SEHAT</div>
        <div class="clinic-address">Jl. Kesehatan No. 123, Kota Anda | Telp: (021) 12345678</div>
        <div class="clinic-address">Email: info@kliniksehat.com | Website: www.kliniksehat.com</div>
    </div>
    
    <div class="title">
        DATA PASIEN
    </div>
    
    <div class="patient-card">
        <div class="info-row">
            <div class="label">Nomor Rekam Medis:</div>
            <div class="value"><strong>{{ $patient->medical_record_number }}</strong></div>
        </div>
        <div class="info-row">
            <div class="label">Nama Lengkap:</div>
            <div class="value">{{ $patient->name }}</div>
        </div>
        <div class="info-row">
            <div class="label">Jenis Kelamin:</div>
            <div class="value">
                <span class="badge {{ $patient->gender == 'L' ? 'badge-male' : 'badge-female' }}">
                    {{ $patient->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>
        </div>
        <div class="info-row">
            <div class="label">Tempat, Tanggal Lahir:</div>
            <div class="value">{{ \Carbon\Carbon::parse($patient->birth_date)->format('d F Y') }} ({{ \Carbon\Carbon::parse($patient->birth_date)->age }} tahun)</div>
        </div>
        <div class="info-row">
            <div class="label">Email:</div>
            <div class="value">{{ $patient->email }}</div>
        </div>
        <div class="info-row">
            <div class="label">Nomor Telepon:</div>
            <div class="value">{{ $patient->phone }}</div>
        </div>
        <div class="info-row">
            <div class="label">Alamat:</div>
            <div class="value">{{ $patient->address }}</div>
        </div>
        <div class="info-row">
            <div class="label">Tanggal Registrasi:</div>
            <div class="value">{{ $patient->created_at->format('d F Y H:i:s') }}</div>
        </div>
    </div>
    
    @if($patient->appointments->count() > 0)
    <div class="section">
        <div class="section-title">📅 RIWAYAT JANJI TEMU ({{ $patient->appointments->count() }} kunjungan)</div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Status</th>
                    <th>Keluhan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patient->appointments as $appointment)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y H:i') }}</td>
                    <td>{{ $appointment->doctor->name }}</td>
                    <td>{{ $appointment->doctor->specialization }}</td>
                    <td>
                        @if($appointment->status == 'pending')
                            Menunggu
                        @elseif($appointment->status == 'confirmed')
                            Dikonfirmasi
                        @elseif($appointment->status == 'completed')
                            Selesai
                        @else
                            Dibatalkan
                        @endif
                    </td>
                    <td>{{ $appointment->complaint ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    
    @if($patient->medicalRecords->count() > 0)
    <div class="section">
        <div class="section-title">📋 RIWAYAT REKAM MEDIS ({{ $patient->medicalRecords->count() }} catatan)</div>
        @foreach($patient->medicalRecords as $record)
        <div style="margin-bottom: 20px; border: 1px solid #eee; padding: 12px; border-radius: 5px;">
            <div style="font-weight: bold; margin-bottom: 8px; background: #f8f9fa; padding: 5px;">
                Tanggal: {{ \Carbon\Carbon::parse($record->record_date)->format('d F Y') }} | Dokter: {{ $record->doctor->name }}
            </div>
            <div style="margin-bottom: 8px;">
                <strong>Diagnosis:</strong><br>
                {{ $record->diagnosis }}
            </div>
            <div style="margin-bottom: 8px;">
                <strong>Penanganan:</strong><br>
                {{ $record->treatment }}
            </div>
            @if($record->prescription)
            <div>
                <strong>Resep Obat:</strong><br>
                {{ $record->prescription }}
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
    
    <div class="footer">
        <p>Dokumen ini adalah bukti resmi data pasien dari Klinik Sehat</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
        <p>© {{ date('Y') }} Klinik Sehat - Sistem Informasi Klinik</p>
    </div>
</body>
</html>
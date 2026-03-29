<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis - {{ $medicalRecord->patient->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
        }
        .clinic-address {
            font-size: 12px;
            color: #666;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-row {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        .content {
            margin-left: 20px;
        }
        .section {
            margin-top: 20px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .section-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
            background: #f0f0f0;
            padding: 5px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
        .print-btn {
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .print-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" class="print-btn">Cetak / Print</button>
        <button onclick="window.close()" class="print-btn" style="background: #f44336;">Tutup</button>
    </div>
    
    <div class="header">
        <div class="clinic-name">KLINIK SEHAT</div>
        <div class="clinic-address">Jl. Kesehatan No. 123, Kota Anda | Telp: (021) 12345678</div>
        <div class="clinic-address">Email: info@kliniksehat.com | Website: www.kliniksehat.com</div>
    </div>
    
    <div class="title">
        REKAM MEDIS PASIEN
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <span class="label">No. Rekam Medis:</span>
            <span>{{ $medicalRecord->patient->medical_record_number }}</span>
        </div>
        <div class="info-row">
            <span class="label">Tanggal Kunjungan:</span>
            <span>{{ \Carbon\Carbon::parse($medicalRecord->record_date)->format('d/m/Y') }}</span>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Data Pasien</div>
        <div class="info-row">
            <span class="label">Nama Pasien:</span>
            <span>{{ $medicalRecord->patient->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Tempat, Tanggal Lahir:</span>
            <span>{{ \Carbon\Carbon::parse($medicalRecord->patient->birth_date)->format('d/m/Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Jenis Kelamin:</span>
            <span>{{ $medicalRecord->patient->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
        </div>
        <div class="info-row">
            <span class="label">Alamat:</span>
            <span>{{ $medicalRecord->patient->address }}</span>
        </div>
        <div class="info-row">
            <span class="label">Telepon:</span>
            <span>{{ $medicalRecord->patient->phone }}</span>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Data Kunjungan</div>
        <div class="info-row">
            <span class="label">Dokter Pemeriksa:</span>
            <span>{{ $medicalRecord->doctor->name }} ({{ $medicalRecord->doctor->specialization }})</span>
        </div>
        <div class="info-row">
            <span class="label">Keluhan:</span>
            <span>{{ $medicalRecord->appointment->complaint ?: '-' }}</span>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Hasil Pemeriksaan</div>
        <div class="info-row">
            <span class="label">Diagnosis:</span>
            <div class="content">{{ $medicalRecord->diagnosis }}</div>
        </div>
        <div class="info-row">
            <span class="label">Penanganan:</span>
            <div class="content">{{ $medicalRecord->treatment }}</div>
        </div>
        @if($medicalRecord->prescription)
        <div class="info-row">
            <span class="label">Resep Obat:</span>
            <div class="content">{{ $medicalRecord->prescription }}</div>
        </div>
        @endif
    </div>
    
    <div class="footer">
        <p>Dokumen ini adalah bukti resmi rekam medis dari Klinik Sehat</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
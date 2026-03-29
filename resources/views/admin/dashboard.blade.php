@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@push('styles')
<style>
    /* ── Stat Cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 1100px) { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px)  { .stat-grid { grid-template-columns: 1fr; } }

    .stat-card {
        background: rgba(255,255,255,0.68);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(22,163,74,0.12);
        border-radius: 16px;
        padding: 20px 22px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow:
            0 1px 0 rgba(255,255,255,0.9) inset,
            0 4px 24px rgba(22,163,74,0.06),
            0 1px 3px rgba(0,0,0,0.04);
        opacity: 0;
        transform: translateY(14px);
        animation: fadeUp 0.45s ease forwards;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .stat-card:hover {
        box-shadow:
            0 1px 0 rgba(255,255,255,0.9) inset,
            0 8px 32px rgba(22,163,74,0.1),
            0 2px 6px rgba(0,0,0,0.06);
        transform: translateY(-2px);
    }
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.11s; }
    .stat-card:nth-child(3) { animation-delay: 0.17s; }
    .stat-card:nth-child(4) { animation-delay: 0.23s; }

    .stat-icon-wrap {
        width: 48px; height: 48px;
        border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap svg { width: 22px; height: 22px; }

    .si-blue   { background: rgba(59,130,246,0.1);  color: #2563eb; border: 1px solid rgba(59,130,246,0.18); }
    .si-green  { background: rgba(22,163,74,0.1);   color: #166534; border: 1px solid rgba(22,163,74,0.2); }
    .si-amber  { background: rgba(234,179,8,0.1);   color: #854d0e; border: 1px solid rgba(234,179,8,0.2); }
    .si-red    { background: rgba(239,68,68,0.08);  color: #991b1b; border: 1px solid rgba(239,68,68,0.18);}

    .stat-label {
        font-size: 11.5px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 4px;
        letter-spacing: 0.2px;
    }
    .stat-value {
        font-family: 'Fraunces', serif;
        font-size: 30px;
        font-weight: 500;
        color: #052e16;
        letter-spacing: -0.8px;
        line-height: 1;
    }
    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 10.5px;
        font-weight: 600;
        background: #dcfce7;
        color: #166534;
        border-radius: 20px;
        padding: 2px 8px;
        margin-top: 6px;
    }

    /* ── Bottom grid ── */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 860px) { .bottom-grid { grid-template-columns: 1fr; } }

    .panel {
        background: rgba(255,255,255,0.72);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(22,163,74,0.12);
        border-radius: 16px;
        overflow: hidden;
        box-shadow:
            0 1px 0 rgba(255,255,255,0.9) inset,
            0 4px 24px rgba(22,163,74,0.05),
            0 1px 3px rgba(0,0,0,0.04);
        opacity: 0;
        transform: translateY(14px);
        animation: fadeUp 0.45s ease forwards;
    }
    .panel:nth-child(1) { animation-delay: 0.3s; }
    .panel:nth-child(2) { animation-delay: 0.38s; }

    .panel-header {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(22,163,74,0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .panel-title {
        font-size: 14px;
        font-weight: 600;
        color: #14532d;
        letter-spacing: -0.2px;
    }
    .panel-title-dot {
        display: inline-block;
        width: 6px; height: 6px;
        border-radius: 50%;
        background: #4ade80;
        margin-right: 8px;
        vertical-align: middle;
    }
    .panel-badge {
        font-size: 10.5px;
        font-weight: 600;
        color: #166534;
        background: #dcfce7;
        border: 1px solid rgba(22,163,74,0.2);
        padding: 3px 10px;
        border-radius: 20px;
    }
    .panel-body { padding: 12px 16px; }

    /* Appointment item */
    .appt-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 12px;
        border-radius: 11px;
        margin-bottom: 6px;
        background: rgba(240,253,244,0.6);
        border: 1px solid rgba(22,163,74,0.07);
        transition: background 0.18s, border-color 0.18s;
    }
    .appt-item:hover {
        background: rgba(220,252,231,0.6);
        border-color: rgba(22,163,74,0.15);
    }
    .appt-item:last-child { margin-bottom: 0; }

    .appt-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4ade80, #16a34a);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #fff;
        flex-shrink: 0; margin-right: 11px;
    }
    .appt-name {
        font-size: 13px; font-weight: 600; color: #14532d;
        margin-bottom: 2px;
    }
    .appt-doctor {
        font-size: 11.5px; color: #64748b;
    }
    .appt-right { text-align: right; flex-shrink: 0; }
    .appt-time {
        font-size: 12px; font-weight: 600; color: #166534;
        margin-top: 4px;
    }

    /* Status badges */
    .badge {
        display: inline-flex; align-items: center;
        padding: 3px 9px; border-radius: 20px;
        font-size: 10.5px; font-weight: 600; letter-spacing: 0.2px;
    }
    .badge::before {
        content: ''; display: inline-block;
        width: 5px; height: 5px; border-radius: 50%;
        margin-right: 5px;
    }
    .badge-pending  { background: rgba(234,179,8,0.1);  color: #854d0e; border: 1px solid rgba(234,179,8,0.2); }
    .badge-pending::before { background: #ca8a04; }
    .badge-confirmed{ background: rgba(22,163,74,0.1);  color: #166534; border: 1px solid rgba(22,163,74,0.2); }
    .badge-confirmed::before { background: #16a34a; }
    .badge-cancelled{ background: rgba(239,68,68,0.08); color: #991b1b; border: 1px solid rgba(239,68,68,0.18);}
    .badge-cancelled::before { background: #ef4444; }
    .badge-done     { background: rgba(59,130,246,0.1); color: #1d4ed8; border: 1px solid rgba(59,130,246,0.18);}
    .badge-done::before { background: #3b82f6; }

    /* Patient item */
    .patient-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 12px;
        border-radius: 11px;
        margin-bottom: 6px;
        background: rgba(240,253,244,0.6);
        border: 1px solid rgba(22,163,74,0.07);
        transition: background 0.18s, border-color 0.18s;
    }
    .patient-item:hover {
        background: rgba(220,252,231,0.6);
        border-color: rgba(22,163,74,0.15);
    }
    .patient-item:last-child { margin-bottom: 0; }

    .patient-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #86efac, #22c55e);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #fff;
        flex-shrink: 0; margin-right: 11px;
    }
    .patient-name {
        font-size: 13px; font-weight: 600; color: #14532d;
        margin-bottom: 2px;
    }
    .patient-mrn {
        font-size: 11px; color: #94a3b8;
        font-family: 'Courier New', monospace; letter-spacing: 0.5px;
    }
    .patient-right { text-align: right; }
    .patient-phone { font-size: 12px; color: #475569; font-weight: 500; }
    .patient-time  { font-size: 10.5px; color: #94a3b8; margin-top: 3px; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 32px 20px;
        color: #94a3b8;
        font-size: 13px;
    }
    .empty-state svg { width: 36px; height: 36px; margin: 0 auto 10px; color: #cbd5e1; display: block; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')

{{-- ── STAT CARDS ── --}}
<div class="stat-grid">

    {{-- Pasien --}}
    <div class="stat-card">
        <div class="stat-icon-wrap si-blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="stat-label">Total Pasien</p>
            <p class="stat-value">{{ number_format($totalPatients) }}</p>
            <span class="stat-trend">↑ Terdaftar</span>
        </div>
    </div>

    {{-- Dokter --}}
    <div class="stat-card">
        <div class="stat-icon-wrap si-green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="stat-label">Total Dokter</p>
            <p class="stat-value">{{ number_format($totalDoctors) }}</p>
            <span class="stat-trend">↑ Aktif</span>
        </div>
    </div>

    {{-- Janji Temu --}}
    <div class="stat-card">
        <div class="stat-icon-wrap si-amber">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="stat-label">Total Janji Temu</p>
            <p class="stat-value">{{ number_format($totalAppointments) }}</p>
            <span class="stat-trend">↑ Semua waktu</span>
        </div>
    </div>

    {{-- Rekam Medis --}}
    <div class="stat-card">
        <div class="stat-icon-wrap si-red">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <p class="stat-label">Total Rekam Medis</p>
            <p class="stat-value">{{ number_format($totalMedicalRecords) }}</p>
            <span class="stat-trend">↑ Tercatat</span>
        </div>
    </div>

</div>

{{-- ── BOTTOM PANELS ── --}}
<div class="bottom-grid">

    {{-- Janji Temu Hari Ini --}}
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">
                <span class="panel-title-dot"></span>Janji Temu Hari Ini
            </h3>
            @if($todayAppointments->count() > 0)
                <span class="panel-badge">{{ $todayAppointments->count() }} jadwal</span>
            @endif
        </div>
        <div class="panel-body">
            @if($todayAppointments->count() > 0)
                @foreach($todayAppointments as $appointment)
                    @php
                        $initials = collect(explode(' ', $appointment->patient->name))
                            ->map(fn($w) => strtoupper(substr($w,0,1)))
                            ->take(2)->implode('');
                    @endphp
                    <div class="appt-item">
                        <div style="display:flex;align-items:center;">
                            <div class="appt-avatar">{{ $initials }}</div>
                            <div>
                                <p class="appt-name">{{ $appointment->patient->name }}</p>
                                <p class="appt-doctor">dr. {{ $appointment->doctor->name }}</p>
                            </div>
                        </div>
                        <div class="appt-right">
                            <span class="badge badge-{{ $appointment->status }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                            <p class="appt-time">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                    Tidak ada janji temu hari ini
                </div>
            @endif
        </div>
    </div>

    {{-- Pasien Terbaru --}}
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">
                <span class="panel-title-dot"></span>Pasien Terbaru
            </h3>
            @if($recentPatients->count() > 0)
                <span class="panel-badge">{{ $recentPatients->count() }} baru</span>
            @endif
        </div>
        <div class="panel-body">
            @if($recentPatients->count() > 0)
                @foreach($recentPatients as $patient)
                    @php
                        $initials = collect(explode(' ', $patient->name))
                            ->map(fn($w) => strtoupper(substr($w,0,1)))
                            ->take(2)->implode('');
                    @endphp
                    <div class="patient-item">
                        <div style="display:flex;align-items:center;">
                            <div class="patient-avatar">{{ $initials }}</div>
                            <div>
                                <p class="patient-name">{{ $patient->name }}</p>
                                <p class="patient-mrn">{{ $patient->medical_record_number }}</p>
                            </div>
                        </div>
                        <div class="patient-right">
                            <p class="patient-phone">{{ $patient->phone }}</p>
                            <p class="patient-time">{{ $patient->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                    Belum ada data pasien
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
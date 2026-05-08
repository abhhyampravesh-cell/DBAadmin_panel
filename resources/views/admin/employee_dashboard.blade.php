@extends('layouts.admin')

@section('page-title', 'Employee Dashboard')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .icon-box.visits { background: #dcfce7; color: #16a34a; }

    .stat-content h3 {
        font-size: 14px;
        color: var(--text-light);
        margin-bottom: 4px;
        font-weight: 500;
    }

    .stat-content h2 {
        font-size: 28px;
        color: var(--text-color);
        font-weight: 700;
    }
</style>
@endsection

@section('content')

    <div class="stats-grid">
        <div class="stat-card">
            <div class="icon-box visits">
                <i class='bx bx-map-pin'></i>
            </div>
            <div class="stat-content">
                <h3>My Total Visits</h3>
                <h2>{{ number_format($totalVisits) }}</h2>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <h2 style="font-size: 18px; margin-bottom: 20px;">My Recent Self Visits</h2>
        <div style="overflow-x: auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Date</th>
                    <th>Store Code</th>
                    <th>Store Type</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentVisits as $visit)
                    <tr>
                        <td>{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('M d, Y h:i A') : 'N/A' }}</td>
                        <td>{{ $visit->store_code ?? 'N/A' }}</td>
                        <td>{{ $visit->store_type ?? 'N/A' }}</td>
                        <td>
                            @if($visit->latitude && $visit->longitude)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $visit->latitude }},{{ $visit->longitude }}" target="_blank" style="color:var(--primary-color); text-decoration:none;">
                                    <i class='bx bx-map'></i> View Map
                                </a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ strtolower($visit->status) === 'pending' ? 'warning' : 'success' }}">
                                {{ ucfirst($visit->status ?? 'active') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--text-light);">No recent visits found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

@endsection

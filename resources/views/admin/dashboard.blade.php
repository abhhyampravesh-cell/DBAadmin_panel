@extends('layouts.admin')

@section('page-title', 'Overview')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .stat-card-modern {
        background: var(--card-bg);
        border-radius: var(--radius-lg);
        padding: 28px;
        display: flex;
        align-items: center;
        gap: 24px;
        border: 1px solid var(--border-color);
        box-shadow: var(--card-shadow);
        backdrop-filter: blur(12px);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        pointer-events: none;
    }

    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
    }

    .icon-wrapper.users { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: #4338ca; }
    .icon-wrapper.visits { background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #15803d; }

    .stat-info h3 {
        font-size: 14px;
        color: var(--text-light);
        margin-bottom: 8px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .stat-info .value {
        font-size: 32px;
        color: var(--text-color);
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .stat-info .trend {
        font-size: 12px;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .trend-up { color: #16a34a; }
</style>
@endsection

@section('content')
    @php
        $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
    @endphp

    <div class="stats-grid">
        <div class="stat-card-modern">
            <div class="icon-wrapper users">
                <i class='bx bx-group'></i>
            </div>
            <div class="stat-info">
                <h3>Total Users</h3>
                <div class="value">{{ number_format($totalUsers) }}</div>
            </div>
        </div>

        <div class="stat-card-modern">
            <div class="icon-wrapper visits">
                <i class='bx bx-map-pin'></i>
            </div>
            <div class="stat-info">
                <h3>Total Visits</h3>
                <div class="value">{{ number_format($totalVisits) }}</div>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-weight: 700;">Recent Self Visits</h2>
            <a href="{{ route($routePrefix . '.visitors') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px;">
                View All <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>
        
        <div class="custom-table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Visit Date</th>
                        <th>User Details</th>
                        <th>Store Info</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentVisits as $visit)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('M d, Y') : 'N/A' }}</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('h:i A') : '' }}</div>
                            </td>
                            <td>
                                @if($visit->user)
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--primary-color);">
                                            {{ strtoupper(substr($visit->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600;">{{ $visit->user->name ?? 'Unknown' }}</div>
                                            <div style="font-size: 12px; color: var(--text-light);">{{ $visit->user->mobile ?? $visit->user->phone_num ?? '' }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge badge-danger">No User</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ $visit->store_code ?? 'N/A' }}</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $visit->store_type ?? 'General' }}</div>
                            </td>
                            <td>
                                @if($visit->latitude && $visit->longitude)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $visit->latitude }},{{ $visit->longitude }}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        <i class='bx bx-map-pin'></i> Open Maps
                                    </a>
                                @else
                                    <span style="color: var(--text-light);">N/A</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = strtolower($visit->status) === 'pending' ? 'badge-warning' : 'badge-success';
                                @endphp
                                <span class="badge {{ $statusClass }}">
                                    {{ ucfirst($visit->status ?? 'Completed') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 40px; color:var(--text-light);">
                                <i class='bx bx-info-circle' style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                                No recent visits found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

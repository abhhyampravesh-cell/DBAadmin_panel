@extends('layouts.admin')

@section('page-title', 'Company Wise SSI')

@section('content')

    <div class="glass-card">
        @if(session('error'))
            <div class="badge badge-danger" style="display: block; width: 100%; padding: 12px; margin-bottom: 20px; text-transform: none;">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="badge badge-success" style="display: block; width: 100%; padding: 12px; margin-bottom: 20px; text-transform: none;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-weight: 700;">SSI Performance List</h2>
            <div style="font-size: 13px; color: var(--text-light);">Total Records: <strong>{{ $ssiListPaginated->total() }}</strong></div>
        </div>
        
        @php
            $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
        @endphp
        
        <div style="margin-bottom: 24px; background: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid var(--border-color);">
            <form action="{{ route($routePrefix . '.ssi_list') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Company Name or Code..." 
                       style="flex: 1; min-width: 280px; padding: 12px 20px; border: 1px solid var(--border-color); border-radius: 12px; outline: none; transition: var(--transition);">
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-search'></i> Search List
                </button>
                @if(request('search'))
                    <a href="{{ route($routePrefix . '.ssi_list') }}" class="btn" style="background: #e2e8f0; color: var(--text-color);">
                        <i class='bx bx-x'></i> Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="custom-table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Company Information</th>
                        <th>Seller SSI</th>
                        <th>AMA SSI</th>
                        <th>Status</th>
                        <th>Total Products</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ssiListPaginated as $row)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: var(--text-color); font-size: 15px;">{{ $row['name'] }}</div>
                                <div style="font-size: 12px; color: var(--text-light); margin-top: 2px;">Code: <span style="color: var(--primary-color); font-weight: 600;">{{ $row['code'] }}</span></div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #16a34a;">{{ $row['seller_ssi'] }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--primary-color);">{{ $row['ama_ssi'] }}</div>
                            </td>
                            <td>
                                <span class="badge badge-success">Active</span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class='bx bx-package' style="font-size: 18px; color: var(--text-light);"></i>
                                    <span style="font-weight: 600;">{{ $row['total_product'] }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 40px; color:var(--text-light);">
                                <i class='bx bx-search-alt' style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                                No companies found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($ssiListPaginated->hasPages())
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border-color);">
            {{ $ssiListPaginated->links() }}
        </div>
        @endif
    </div>

@endsection

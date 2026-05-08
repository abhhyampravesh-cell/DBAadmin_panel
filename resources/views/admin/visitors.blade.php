 @extends('layouts.admin')

@section('page-title', 'Self Visits Management')

@section('styles')
<style>
    .visit-img-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 12px;
        cursor: pointer;
        border: 2px solid #fff;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: var(--transition);
    }
    .visit-img-thumb:hover {
        transform: scale(1.15) rotate(2deg);
        z-index: 10;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2);
    }
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-content {
        max-width: 90vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
    }
    .close {
        position: absolute;
        top: 30px;
        right: 40px;
        color: #fff;
        font-size: 35px;
        cursor: pointer;
        transition: var(--transition);
        background: rgba(255,255,255,0.1);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .close:hover {
        background: rgba(255,255,255,0.2);
        transform: rotate(90deg);
    }
    .search-panel {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('content')

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 800; letter-spacing: -0.02em;">Visit Records</h2>
            <div class="badge badge-primary">Total: {{ $visits->total() }}</div>
        </div>
        
        <div class="search-panel">
            @php
                $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
            @endphp
            <form action="{{ route($routePrefix . '.visitors') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <div style="position: relative; flex: 1; min-width: 300px;">
                    <i class='bx bx-search' style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-light); font-size: 20px;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Store, User, or Phone..." 
                           style="width: 100%; padding: 14px 14px 14px 48px; border: 1px solid var(--border-color); border-radius: 12px; background: #f8fafc; outline: none; transition: var(--transition);">
                </div>
                <button type="submit" class="btn btn-primary">
                    Search Records
                </button>
                @if(request('search'))
                    <a href="{{ route($routePrefix . '.visitors') }}" class="btn" style="background: #f1f5f9; color: var(--text-light);">
                        <i class='bx bx-x'></i> Clear
                    </a>
                @endif
            </form>
        </div>
        
        <div class="custom-table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>User Info</th>
                        <th>Store Details</th>
                        <th>Location</th>
                        <th>Images</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $visit)
                        <tr>
                            <td>
                                <div style="font-weight: 700;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('M d, Y') : 'N/A' }}</div>
                                <div style="font-size: 12px; color: var(--text-light); margin-top: 2px;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('h:i A') : '' }}</div>
                            </td>
                            <td>
                                @if($visit->user)
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="profile-img" style="width: 36px; height: 36px; font-size: 14px;">{{ strtoupper(substr($visit->user->name ?? 'U', 0, 1)) }}</div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--text-color);">{{ $visit->user->name ?? 'Unknown' }}</div>
                                            <div style="font-size: 12px; color: var(--text-light);">{{ $visit->user->mobile ?? $visit->user->phone_num ?? '' }}</div>
                                        </div>
                                    </div>
                                @elseif($visit->admin)
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="profile-img" style="width: 36px; height: 36px; font-size: 14px; background: var(--accent-color);">{{ strtoupper(substr($visit->admin->name ?? 'A', 0, 1)) }}</div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--text-color);">{{ $visit->admin->name ?? 'Unknown' }} <span class="badge badge-primary" style="font-size: 9px; padding: 2px 6px; margin-left: 4px;">Admin</span></div>
                                            <div style="font-size: 12px; color: var(--text-light);">{{ $visit->admin->mobile ?? '' }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge badge-danger">No User</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--primary-color);">{{ $visit->store_code ?? 'N/A' }}</div>
                                <div style="font-size: 12px; color: var(--text-light); margin-top: 2px;">Type: <span style="font-weight: 500;">{{ $visit->store_type ?? 'N/A' }}</span></div>
                            </td>
                            <td>
                                @if($visit->latitude && $visit->longitude)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $visit->latitude }},{{ $visit->longitude }}" target="_blank" class="btn" style="padding: 6px 12px; font-size: 12px; background: #eff6ff; color: #1d4ed8; border-radius: 10px; font-weight: 600;">
                                        <i class='bx bx-map-alt'></i> Open Map
                                    </a>
                                @else
                                    <span style="color:var(--text-light); font-size: 13px;">Location N/A</span>
                                @endif
                            </td>
                             <td>
                                @if($visit->image)
                                    @php
                                        $images = json_decode($visit->image, true);
                                        if(!is_array($images)) $images = [$visit->image];
                                    @endphp
                                    <div style="display: flex; align-items: center; gap: -10px;">
                                    @foreach(array_slice($images, 0, 3) as $img)
                                        @php
                                            $imageUrl = str_starts_with($img, 'http') ? $img : asset(str_replace('public/', '', $img));
                                        @endphp
                                        <img class="visit-img-thumb" src="{{ $imageUrl }}" alt="Visit" onclick="openModal(this.src)" style="{{ $loop->index > 0 ? 'margin-left: -12px;' : '' }}; z-index: {{ 5 - $loop->index }};">
                                    @endforeach
                                    @if(count($images) > 3)
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; border: 2px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; margin-left: -12px; z-index: 1; color: var(--text-light); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">+{{ count($images) - 3 }}</div>
                                    @endif
                                    </div>
                                @else
                                    <span style="color:var(--text-light); font-size:12px;">No Image</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route($routePrefix . '.visitors.edit', $visit->id) }}" class="header-icon" title="Edit" style="width: 36px; height: 36px;">
                                        <i class='bx bx-edit-alt' style="font-size: 18px;"></i>
                                    </a>
                                    <form action="{{ route($routePrefix . '.visitors.delete', $visit->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this visit?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="header-icon" style="width: 36px; height: 36px; border: none; background: none; color: #ef4444;" title="Delete">
                                            <i class='bx bx-trash' style="font-size: 18px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td> 
                        </tr>
@empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light);">No visits found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visits->hasPages())
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border-color);">
            {{ $visits->links() }}
        </div>
        @endif
    </div>

     <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImg">
    </div>  

     <script>
        var modal = document.getElementById("imageModal");
        var modalImg = document.getElementById("modalImg");

        function openModal(src) {
            modal.style.display = "flex";
            modalImg.src = src;
        }

        function closeModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script> 

    
@endsection




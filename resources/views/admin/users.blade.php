@extends('layouts.admin')

@section('page-title', 'Users Management')

@section('content')

    <div class="glass-card">
        @if(session('success'))
            <div style="background-color: #dcfce7; color: #16a34a; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h2 style="font-size: 18px; margin-bottom: 20px;">All Users</h2>
        
        <div style="margin-bottom: 20px;">
            <form action="{{ route('admin.users') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Name, Email, or Phone..." style="padding: 10px 15px; border: 1px solid var(--border-color); border-radius: 8px; width: 100%; max-width: 350px; background: var(--bg-card); color: var(--text-color); outline: none;">
                <button type="submit" style="padding: 10px 20px; background-color: var(--primary-color); color: white; border: none; border-radius: 8px; cursor: pointer; transition: background 0.3s; font-weight: 500;">
                    <i class='bx bx-search' style="margin-right: 5px;"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.users') }}" style="padding: 10px 20px; background-color: #64748b; color: white; text-decoration: none; border-radius: 8px; font-weight: 500; display: inline-flex; align-items: center; transition: background 0.3s;">
                        <i class='bx bx-x' style="margin-right: 5px;"></i> Clear
                    </a>
                @endif
            </form>
        </div>
        <div style="overflow-x: auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Joined At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>#{{ $user->id }}</td>
                        <td><strong>{{ $user->name ?? $user->first_name ?? 'N/A' }}</strong></td>
                        <td>{{ $user->mobile ?? $user->phone_num ?? 'N/A' }}</td>
                        <td>{{ $user->email ?? 'N/A' }}</td>
                        <td>
                            <form action="{{ route('admin.users.status', $user->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="badge {{ ($user->status ?? 'active') == 'active' ? 'success' : 'warning' }}" style="border: none; cursor: pointer;" title="Click to toggle status">
                                    {{ ucfirst($user->status ?? 'active') }}
                                </button>
                            </form>
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                        <td style="display: flex; gap: 10px; align-items: center; justify-content: center;">
                            <a href="{{ route('admin.users.edit', $user->id) }}" style="color: var(--text-light); text-decoration: none;" title="Edit">
                                <i class='bx bx-edit' style="font-size: 18px;"></i>
                            </a>
                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; padding: 0; color: #ff4d4f; cursor: pointer;" title="Delete">
                                    <i class='bx bx-trash' style="font-size: 18px;"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--text-light);">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        
        @if($users->hasPages())
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border-color);">
            {{ $users->links() }}
        </div>
        @endif
    </div>

@endsection

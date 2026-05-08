@extends('layouts.admin')

@section('page-title', 'Edit User')

@section('content')

    <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 18px;">Edit User Details</h2>
            <a href="{{ route('admin.users') }}" style="text-decoration: none; color: var(--primary-color); font-weight: 500;">
                <i class='bx bx-arrow-back'></i> Back to Users
            </a>
        </div>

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

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? $user->first_name) }}" required 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="mobile" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Phone / Mobile</label>
                <input type="text" name="mobile" id="mobile" value="{{ old('mobile', $user->mobile ?? $user->phone_num) }}" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label for="status" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Status</label>
                <select name="status" id="status" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; background-color: white;">
                    <option value="active" {{ old('status', $user->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button type="submit" style="background-color: var(--primary-color); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%;">
                Update User
            </button>
        </form>
    </div>

@endsection

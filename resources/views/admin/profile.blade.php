@extends('layouts.admin')

@section('page-title', 'My Profile')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="glass-card">
        <div style="text-align: center; margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 800; letter-spacing: -0.02em;">Account Settings</h2>
            <p style="color: var(--text-light); font-size: 14px;">Update your name and security credentials</p>
        </div>

        @if(session('success'))
            <div class="badge badge-success" style="display: block; width: 100%; padding: 14px; margin-bottom: 24px; text-transform: none; border-radius: 12px;">
                <i class='bx bx-check-circle'></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="badge badge-danger" style="display: block; width: 100%; padding: 14px; margin-bottom: 24px; text-transform: none; border-radius: 12px; text-align: left;">
                <ul style="padding-left: 20px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
        @endphp
        <form method="POST" action="{{ route($routePrefix . '.profile.update') }}">
            @csrf
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.05em;">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required 
                       style="width: 100%; padding: 12px 18px; border-radius: 12px; border: 1px solid var(--border-color); background: #f8fafc; outline: none; transition: var(--transition);">
            </div>

            {{-- Hidden fields for required data --}}
            <input type="hidden" name="email" value="{{ $admin->email }}">
            <input type="hidden" name="mobile" value="{{ $admin->mobile }}">

            <div style="padding-top: 24px; border-top: 1px solid var(--border-color); margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px;">Change Password</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.05em;">New Password</label>
                        <input type="password" name="password" placeholder="••••••••" 
                               style="width: 100%; padding: 12px 18px; border-radius: 12px; border: 1px solid var(--border-color); background: #f8fafc; outline: none; transition: var(--transition);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.05em;">Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" 
                               style="width: 100%; padding: 12px 18px; border-radius: 12px; border: 1px solid var(--border-color); background: #f8fafc; outline: none; transition: var(--transition);">
                    </div>
                </div>
                <p style="font-size: 12px; color: var(--text-light); margin-top: 12px;">Leave blank if you don't want to change password.</p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px; margin-top: 32px;">
                Update Settings
            </button>
        </form>
    </div>
</div>

<style>
    input:focus {
        border-color: var(--primary-color) !important;
        background: #fff !important;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
</style>
@endsection

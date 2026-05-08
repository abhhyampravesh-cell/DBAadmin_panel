@extends('layouts.admin')

@section('page-title', 'Edit Self Visit')

@section('content')

    <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            @php
                $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
            @endphp
            <h2 style="font-size: 18px;">Edit Visit Details</h2>
            <a href="{{ route($routePrefix . '.visitors') }}" style="text-decoration: none; color: var(--primary-color); font-weight: 500;">
                <i class='bx bx-arrow-back'></i> Back to Visits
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

        <form action="{{ route($routePrefix . '.visitors.update', $visit->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label for="store_code" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Store Code</label>
                <input type="text" name="store_code" id="store_code" value="{{ old('store_code', $visit->store_code) }}" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="store_type" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Store Type</label>
                <input type="text" name="store_type" id="store_type" value="{{ old('store_type', $visit->store_type) }}" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="remarks" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Remarks</label>
                <textarea name="remarks" id="remarks" rows="4" 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none;">{{ old('remarks', $visit->remarks) }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; color: var(--text-color); font-weight: 500;">Current Images</label>
                @if($visit->image)
                    @php
                        $images = json_decode($visit->image, true);
                        if(!is_array($images)) $images = [$visit->image];
                    @endphp
                    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px;">
                        @foreach($images as $img)
                            @php
                                $imageUrl = str_starts_with($img, 'http') ? $img : asset(str_replace('public/', '', $img));
                            @endphp
                            <div style="position: relative;">
                                <img src="{{ $imageUrl }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--text-light); font-size: 14px;">No images uploaded.</p>
                @endif
                
                <label for="image" style="display: block; margin-bottom: 5px; color: var(--text-color); font-weight: 500;">Upload New Images (This will replace existing images)</label>
                <input type="file" name="image[]" id="image" multiple accept="image/*" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; background: var(--bg-card); color: var(--text-color);">
                <small style="color: var(--text-light);">Select one or more images. New uploads will overwrite the current ones.</small>
            </div>

            <button type="submit" style="background-color: var(--primary-color); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%;">
                Update Visit
            </button>
        </form>
    </div>

@endsection

@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Edit Event</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.events.index') }}">Events</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Event</h4>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="title_uz" class="form-label">Title (Uzbek)</label>
                                <input type="text" class="form-control" id="title_uz" name="title_uz" value="{{ old('title_uz', $event->title_uz) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="title_ru" class="form-label">Title (Russian)</label>
                                <input type="text" class="form-control" id="title_ru" name="title_ru" value="{{ old('title_ru', $event->title_ru) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="title_en" class="form-label">Title (English)</label>
                                <input type="text" class="form-control" id="title_en" name="title_en" value="{{ old('title_en', $event->title_en) }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="description_uz" class="form-label">Description (Uzbek)</label>
                                <textarea class="form-control" id="description_uz" name="description_uz" rows="3">{{ old('description_uz', $event->description_uz) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="description_ru" class="form-label">Description (Russian)</label>
                                <textarea class="form-control" id="description_ru" name="description_ru" rows="3">{{ old('description_ru', $event->description_ru) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="description_en" class="form-label">Description (English)</label>
                                <textarea class="form-control" id="description_en" name="description_en" rows="3">{{ old('description_en', $event->description_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if($event->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title_en }}" width="100">
                            </div>
                        @endif
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('page-title', 'Create Category')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Create New Category</h4>
                <div class="card-header-action">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name_uz">Category Name (Uzbek) <span class="text-danger">*</span></label>
                        <input type="text" name="name_uz" id="name_uz" class="form-control" value="{{ old('name_uz') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="name_ru">Category Name (Russian) <span class="text-danger">*</span></label>
                        <input type="text" name="name_ru" id="name_ru" class="form-control" value="{{ old('name_ru') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="name_en">Category Name (English) <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" id="name_en" class="form-control" value="{{ old('name_en') }}" required>
                    </div>

                    <div class="form-group text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
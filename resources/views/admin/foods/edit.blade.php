@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Edit Food</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.foods.index') }}">Foods</a></li>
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
                <h4 class="card-title">Edit Food</h4>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('admin.foods.update', $food) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name_uz" class="form-label">Name (Uzbek)</label>
                                <input type="text" class="form-control" id="name_uz" name="name_uz" value="{{ old('name_uz', $food->name_uz) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name_ru" class="form-label">Name (Russian)</label>
                                <input type="text" class="form-control" id="name_ru" name="name_ru" value="{{ old('name_ru', $food->name_ru) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name_en" class="form-label">Name (English)</label>
                                <input type="text" class="form-control" id="name_en" name="name_en" value="{{ old('name_en', $food->name_en) }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $food->description) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $food->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name_uz }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if($food->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name_en }}" width="100">
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Sizes and Prices</label>
                        <div id="sizes-container">
                            @if(old('sizes'))
                                @foreach(old('sizes') as $index => $size)
                                    <div class="row size-row mb-2">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="sizes[{{ $index }}][size]" placeholder="Size (e.g., Small, Medium, Large)" value="{{ $size['size'] }}">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control" name="sizes[{{ $index }}][price]" placeholder="Price" step="0.01" min="0" value="{{ $size['price'] }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @elseif($food->sizes_prices)
                                @php
                                    $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                                @endphp
                                @if(is_array($sizes))
                                    @foreach($sizes as $index => $size)
                                        <div class="row size-row mb-2">
                                            <div class="col-md-6">
                                                <input type="text" class="form-control" name="sizes[{{ $index }}][size]" placeholder="Size (e.g., Small, Medium, Large)" value="{{ $size['size'] ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" class="form-control" name="sizes[{{ $index }}][price]" placeholder="Price" step="0.01" min="0" value="{{ $size['price'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            @else
                                <div class="row size-row mb-2">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="sizes[0][size]" placeholder="Size (e.g., Small, Medium, Large)">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" name="sizes[0][price]" placeholder="Price" step="0.01" min="0">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-size">Add Another Size</button>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Food</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate initial size index
        let sizeIndex = <?php 
            if (old('sizes')) {
                echo count(old('sizes'));
            } elseif ($food->sizes_prices) {
                $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                echo is_array($sizes) ? count($sizes) : 1;
            } else {
                echo 1;
            }
        ?>;
        
        const container = document.getElementById('sizes-container');
        const addButton = document.getElementById('add-size');
        
        addButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.className = 'row size-row mb-2';
            newRow.innerHTML = `
                <div class="col-md-6">
                    <input type="text" class="form-control" name="sizes[${sizeIndex}][size]" placeholder="Size (e.g., Small, Medium, Large)">
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" name="sizes[${sizeIndex}][price]" placeholder="Price" step="0.01" min="0">
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            sizeIndex++;
        });
    });
</script>
@endsection
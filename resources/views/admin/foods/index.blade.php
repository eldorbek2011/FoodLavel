@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Foods</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Foods</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">Food List</h4>
                    <a href="{{ route('admin.foods.create') }}" class="btn btn-primary">Add New Food</a>
                </div>
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name (UZ)</th>
                            <th>Name (RU)</th>
                            <th>Name (EN)</th>
                            <th>Category</th>
                            <th>Image</th>
                            <th>Sizes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($foods as $food)
                        <tr>
                            <td>{{ $food->id }}</td>
                            <td>{{ $food->name_uz }}</td>
                            <td>{{ $food->name_ru }}</td>
                            <td>{{ $food->name_en }}</td>
                            <td>{{ $food->category->name_uz ?? 'N/A' }}</td>
                            <td>
                                @if($food->image)
                                    <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name_en }}" width="50">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>
                                @if($food->sizes_prices && is_array($food->sizes_prices))
                                    @foreach($food->sizes_prices as $size)
                                        {{ $size['size'] }}: ${{ $size['price'] }}<br>
                                    @endforeach
                                @else
                                    No sizes
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.foods.edit', $food) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.foods.destroy', $food) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No foods found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                {{ $foods->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
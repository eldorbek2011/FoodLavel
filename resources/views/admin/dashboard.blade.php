@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@push('styles')
    <!-- Page Specific CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bundles/apexcharts/apexcharts.css') }}">
@endpush

@section('content')
    <div class="row">
        <!-- Your dashboard content here -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Welcome to Dashboard</h4>
                </div>
                <div class="card-body">
                    <!-- Your dashboard widgets and content go here -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Page Specific JS -->
    <script src="{{ asset('assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/page/index.js') }}"></script>
@endpush

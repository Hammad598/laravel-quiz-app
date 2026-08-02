@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('Monitor Details') }}</h1>
        <a href="{{ route('admin.monitor.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> {{ __('Go Back') }}
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ __('Picture Details') }}</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if ($pictures->path)
                            <img src="{{ asset('storage/' . $pictures->path) }}" class="img-fluid rounded" alt="Picture">
                        @else
                            <p>No image available</p>
                        @endif
                    </div>
                    <div class="mt-4">
                        <p><strong>{{ __('ID:') }}</strong> {{ $pictures->id }}</p>
                        <p><strong>{{ __('User ID:') }}</strong> {{ $pictures->user_id }}</p>
                        <p><strong>{{ __('Test ID:') }}</strong> {{ $pictures->test_id }}</p>
                        <p><strong>{{ __('Path:') }}</strong> {{ $pictures->path }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Content Row -->

</div>
@endsection

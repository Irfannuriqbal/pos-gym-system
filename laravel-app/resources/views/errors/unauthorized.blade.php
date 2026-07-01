{{-- 
    ERROR PAGES
    
    These are generic error pages that display when certain HTTP errors occur.
    Pages are located in: resources/views/errors/
--}}

@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row text-center">
        <div class="col-md-6 mx-auto">
            <div class="card bg-dark border-danger">
                <div class="card-body p-5">
                    <h1 class="display-1 text-danger">
                        <i class="fas fa-lock"></i>
                    </h1>
                    <h2 class="mb-3">Unauthorized Access</h2>
                    <p class="text-muted mb-4">
                        You do not have permission to access this resource. 
                        If you believe this is an error, please contact the administrator.
                    </p>
                    
                    <div class="alert alert-warning" role="alert">
                        <small>
                            <strong>Security Note:</strong> This incident has been logged for security purposes.
                        </small>
                    </div>
                    
                    <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin-dashboard') : route('kasir-dashboard')) : route('login') }}" 
                       class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

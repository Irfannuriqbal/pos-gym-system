@extends('layouts.app')

@section('title', 'Login - POS Gym System')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-dumbbell text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3 mb-1">POS Gym System</h2>
                        <p class="text-muted">Sistem Transaksi Aman</p>
                    </div>

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control bg-dark border-secondary text-light {{ $errors->has('email') ? 'is-invalid' : '' }}" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @if ($errors->has('email'))
                                <div class="invalid-feedback d-block">{{ $errors->first('email') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control bg-dark border-secondary text-light {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                                   id="password" name="password" required>
                            @if ($errors->has('password'))
                                <div class="invalid-feedback d-block">{{ $errors->first('password') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <hr class="border-secondary">

                    <div class="text-center">
                        <small class="text-muted">Credentials for Testing:</small><br>
                        <small class="text-warning">Admin: admin@gym.local / admin123</small><br>
                        <small class="text-warning">Kasir: kasir@gym.local / kasir123</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

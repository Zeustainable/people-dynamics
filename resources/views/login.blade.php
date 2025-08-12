@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center text-center" style="min-height: 90vh;">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="card border border-0">
            <div class="card-header bg-primary text-white pt-3">
                <h1 class="text-center text-uppercase fw-bolder fs-3">People Dynamics</h1>
            </div>
            <div class="card-body">
                <div class="col text-start">
                    <div class="row-md-3 mb-3">
                        <label for="email_address" class="form-label fw-medium">Enter Email Address</label>
                        <input type="email" class="form-control" id="email_address" name="email_address" placeholder="Email Address" required>
                    </div>
                    <div class="row-md-3 my-3">
                        <label for="password" class="form-label fw-medium">Enter Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="text-center mt-2">
                    <a href="{{ route('register.form') }}" class="text-decoration-none">Don't have an account? Register</a>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-1">Sign In</button>
            </div>
        </div>
    </form>
</div>

@endsection
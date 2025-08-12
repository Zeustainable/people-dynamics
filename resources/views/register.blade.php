@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center text-center" style="min-height: 90vh;">
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="card border border-0">
            <div class="card-header bg-success text-white pt-3">
                <h1 class="text-center text-uppercase fw-bolder fs-3">Register</h1>
            </div>
            <div class="card-body">
                <div class="col text-start">

                    {{-- Display Errors --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="first_name" class="form-label fw-medium">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter First Name" required value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label fw-medium">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter Last Name" required value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label for="email_address" class="form-label fw-medium">Email Address</label>
                        <input type="email" class="form-control" id="email_address" name="email_address" placeholder="Enter Email Address" required value="{{ old('email_address') }}">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-medium">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success w-100 mb-1">Register</button>
                <div class="text-center mt-2">
                    <a href="{{ route('login') }}" class="text-decoration-none">Already have an account? Login</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
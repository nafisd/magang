@extends('layouts.auth')

@section('content')
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="col-md-5">

            <div class="login-card">
                <h3 class="login-title">Welcome Back</h3>

                <form method="POST" action="{{ route('login') }}" autocomplete="off">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control form-control-lg" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control form-control-lg" name="password" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">Login</button>
                </form>

                @if($errors->any())
                    <div class="alert alert-danger mt-3">
                        {{ $errors->first() }}
                    </div>
                @endif
            </div>

            <div class="demo-info mt-3">
                <p class="text-center fw-semibold">Akun demo:</p>
                <p>Admin : <b>admin@example.com</b> / password123</p>
                <p>User : <b>guest@example.com</b> / password123</p>
            </div>

        </div>
    </div>
@endsection

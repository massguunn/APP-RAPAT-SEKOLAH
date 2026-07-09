@extends('layouts.auth')

@section('title','Login')

@section('content')

<div class="container-fluid p-0">

    <div class="row g-0 auth-wrapper">

        <!-- Panel Kiri -->
        <div class="col-lg-4 left-panel">

            <div class="left-content">

                <img src="{{ asset('assets/images/logo.jpeg') }}" class="logo">

                <h2>SMAN 1 KERUAK</h2>

                <h4>Komite Sekolah & Wali Murid</h4>

                <div class="description">

                    <h3>SISTEM INFORMASI RAPAT</h3>

                    <p>

                        Kelola rapat antara komite sekolah
                        dan wali murid secara digital
                        dengan mudah dan terstruktur.

                    </p>

                </div>

                <img src="{{ asset('assets/images/login-image.png') }}"
                     class="bottom-image">

            </div>

        </div>

        <!-- Panel Kanan -->

        <div class="col-lg-8 right-panel">

            <div class="login-card">

                <h1>SELAMAT DATANG!</h1>

                <p>Masuk untuk mengakses sistem</p>

                @if(session('success'))
                <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            
                    {{ session('success') }}
            
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            
                </div>
            @endif
            
            @if ($errors->any())
            <div id="error-alert" class="alert alert-danger alert-dismissible fade show" role="alert">
            
                {{ $errors->first() }}
            
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            
            </div>
            @endif

                <form action="{{ url('/login') }}" method="POST">

                    @csrf
                
                    <div class="mb-3">
                
                        <label>Username</label>
                
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            required>
                
                    </div>
                
                    <div class="mb-3">
                
                        <label>Password</label>
                
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>
                
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="form-check">
                    
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember">
                    
                            <label class="form-check-label">
                    
                                Ingat saya
                    
                            </label>
                    
                        </div>
                    
                        <a href="#" class="text-decoration-none">
                    
                            Lupa Password?
                    
                        </a>
                    
                    </div>
                
                    <button class="btn btn-primary w-100">
                
                        Login
                
                    </button>

                    <div class="text-center mt-4">

                        <hr>
                    
                        <p class="text-muted mb-2">
                    
                            Belum mempunyai akun?
                    
                        </p>
                    
                        <a href="{{ route('register') }}"
                           class="text-decoration-none fw-bold">
                    
                            Daftar di sini
                    
                        </a>
                    
                    </div>
                
                </form>

            </div>

        </div>

    </div>

</div>

@endsection
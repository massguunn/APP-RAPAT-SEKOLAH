@extends('layouts.auth')

@section('title','Register')

@section('content')

<div class="container-fluid p-0">

    <div class="row g-0 auth-wrapper">

        <!-- LEFT PANEL -->
        <div class="col-lg-4 left-panel">

            <div class="left-content">

                <img src="{{ asset('assets/images/logo.jpeg') }}" class="logo">

                <h2>SMAN 1 KERUAK</h2>

                <h4>Komite Sekolah & Wali Murid</h4>

                <div class="description">

                    <h3>REGISTRASI AKUN</h3>

                    <p>

                        Silakan lengkapi data diri untuk
                        mendapatkan akses ke Sistem Informasi Rapat.

                    </p>

                </div>

                <img src="{{ asset('assets/images/logo.jpeg') }}"
                    class="bottom-image">

            </div>

        </div>

        <!-- RIGHT PANEL -->

        <div class="col-lg-8 right-panel">

            <div class="login-card">

                <h1>REGISTRASI</h1>

                <p>Silakan isi data berikut</p>
                @if ($errors->any())

                <div class="alert alert-danger">
                
                    <ul class="mb-0">
                
                        @foreach ($errors->all() as $error)
                
                            <li>{{ $error }}</li>
                
                        @endforeach
                
                    </ul>
                
                </div>
                
                @endif

                <form action="{{ route('register.store') }}" method="POST">

                    @csrf
                
                    <div class="row">
                
                        <div class="col-md-6 mb-3">
                
                            <label>Nama Lengkap</label>
                
                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                value="{{ old('nama') }}"
                                required>
                
                        </div>
                
                        <div class="col-md-6 mb-3">
                
                            <label>Username</label>
                
                            <input
                                type="text"
                                class="form-control"
                                name="username"
                                value="{{ old('username') }}"
                                required>
                
                        </div>
                
                    </div>
                
                    <div class="mb-3">
                
                        <label>Email</label>
                
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            value="{{ old('email') }}">
                
                    </div>
                
                    <div class="mb-3">
                
                        <label>No HP</label>
                
                        <input
                            type="text"
                            class="form-control"
                            name="no_hp"
                            value="{{ old('no_hp') }}">
                
                    </div>
                
                    <div class="mb-3">
                
                        <label>Password</label>
                
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            required>
                
                    </div>
                
                    <div class="mb-4">
                
                        <label>Konfirmasi Password</label>
                
                        <input
                            type="password"
                            class="form-control"
                            name="password_confirmation"
                            required>
                
                    </div>
                
                    <button type="submit" class="btn btn-primary w-100">
                
                        Daftar
                
                    </button>
                
                </form>
                
                <div class="text-center mt-3">
                
                    Sudah punya akun?
                
                    <a href="{{ route('login') }}">
                
                        Login
                
                    </a>
                
                </div>

                    @csrf
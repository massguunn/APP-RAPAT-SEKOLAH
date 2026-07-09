@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="dashboard-header">

    <h2>DASHBOARD</h2>

    <p>Selamat Datang, {{ $username }}</p>

</div>

@include('dashboard.components.card-statistik')

<div class="row mt-4">

    <div class="col-lg-6">

        @include('dashboard.components.jadwal')

    </div>

    <div class="col-lg-6">

        @include('dashboard.components.calendar')

    </div>

</div>

@endsection
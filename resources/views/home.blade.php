@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container mt-5">

    <h1 class="mb-4">
        Dashboard
    </h1>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-lg">
                <div class="card-body">
                    <h5>Total Tugas</h5>
                    <h2>{{ $total }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success shadow-lg">
                <div class="card-body">
                    <h5>Tugas Selesai</h5>
                    <h2>{{ $selesai }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-dark bg-warning shadow-lg">
                <div class="card-body">
                    <h5>Belum Selesai</h5>
                    <h2>{{ $belum }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-4 shadow">
        <div class="card-body">

            <h3>
                Halo, {{ Auth::user()->name }} 👋
                <div class="card mt-4 mb-4">
    <div class="card-body">

        <h5 class="mb-3">
            Progress Penyelesaian Tugas
        </h5>

        <div class="progress" style="height: 30px;">

            <div
                class="progress-bar bg-success"
                role="progressbar"
                style="width: {{ $persen }}%;">

                {{ $persen }}%

            </div>

        </div>

    </div>
</div>
            </h3>

            <p class="mb-0">
                Kelola tugas harianmu dengan mudah dan pantau progres penyelesaiannya disini.
            </p>

        </div>
    </div>

</div>

@endsection
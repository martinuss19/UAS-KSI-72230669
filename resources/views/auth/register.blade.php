@extends('layouts.app')

@section('title', 'Register')

@section('content')

<h1>Register</h1>

<form action="/register" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text"
               name="name"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password"
               name="password"
               class="form-control">
    </div>

    <button class="btn btn-primary">
        Register
    </button>

</form>

@endsection
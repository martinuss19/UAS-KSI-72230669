@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<form method="GET" action="/tasks" class="mb-3">

    <div class="row">

        <div class="col-md-6">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari tugas..."
                value="{{ request('search') }}">

        </div>

        <div class="col-md-4">

            <select
                name="status"
                class="form-select">

                <option value="">Semua</option>

                <option value="belum"
                    {{ request('status') == 'belum' ? 'selected' : '' }}>
                    Belum Selesai
                </option>

                <option value="selesai"
                    {{ request('status') == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

            </select>

        </div>

        <div class="col-md-2">

            <button
                type="submit"
                class="btn btn-primary w-100">

                Cari

            </button>

        </div>

    </div>

</form>

    <title>Daftar Tugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<div class="container mt-5">

    <h1 class="mb-4">Daftar Tugas</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="card shadow mb-4">
    <div class="card-body">
    <form action="/tasks" method="POST" class="d-flex gap-2 mb-4">
        @csrf

        <input
            type="text"
            name="nama_tugas"
            class="form-control"
            placeholder="Masukkan tugas">

        <button type="submit" class="btn btn-primary">
            Tambah
        </button>
    </form>
        </div>
</div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tasks as $task)
            <tr>
                <td>{{ $loop->iteration }}</td>
            <td>@if($task->selesai)
        ✅ {{ $task->nama_tugas }}
    @else
        {{ $task->nama_tugas }}
    @endif</td>

                <td>
                    @if(!$task->selesai)
<form
    action="/tasks/{{ $task->id }}/selesai"
    method="POST"
    style="display:inline;">
    
    @csrf
    @method('PUT')

    <button
        type="submit"
        class="btn btn-success btn-sm">
        Selesai
    </button>
</form>
@endif
                    <a href="/tasks/{{ $task->id }}/edit"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form
                        action="/tasks/{{ $task->id }}"
                        method="POST"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>

@endsection
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Edit Tugas</h1>

    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">
                Nama Tugas
            </label>

            <input
                type="text"
                name="nama_tugas"
                class="form-control"
                value="{{ $task->nama_tugas }}">
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="/tasks" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
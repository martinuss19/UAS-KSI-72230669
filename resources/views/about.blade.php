@extends('layouts.app')

@section('title', 'Tentang Aplikasi')

@section('content')

<div class="container mt-5">

```
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <h1 class="mb-3">📖 Tentang Aplikasi</h1>

        <p>
            Todo List merupakan aplikasi berbasis web yang dibangun menggunakan
            framework Laravel untuk membantu pengguna dalam mengelola tugas
            sehari-hari secara lebih terorganisir. Melalui aplikasi ini,
            pengguna dapat mencatat, memperbarui, menghapus, serta memantau
            progres penyelesaian tugas dengan mudah.
        </p>

        <p class="mb-0">
            Aplikasi ini juga menyediakan sistem autentikasi pengguna sehingga
            setiap pengguna memiliki daftar tugas pribadi yang terpisah.
            Selain itu, dashboard statistik dan progress bar membantu pengguna
            memantau perkembangan tugas yang telah maupun belum diselesaikan.
        </p>

    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <h2 class="mb-3">🚀 Fitur Utama</h2>

        <ul class="list-group">

            <li class="list-group-item">
                ✅ Registrasi dan Login Pengguna
            </li>

            <li class="list-group-item">
                ✅ Menambah, Mengubah, dan Menghapus Tugas
            </li>

            <li class="list-group-item">
                ✅ Menandai Tugas Sebagai Selesai
            </li>

            <li class="list-group-item">
                ✅ Dashboard Statistik Tugas
            </li>

            <li class="list-group-item">
                ✅ Progress Penyelesaian Tugas
            </li>

            <li class="list-group-item">
                ✅ Filter Tugas Berdasarkan Status
            </li>

            <li class="list-group-item">
                ✅ Data Tugas Terpisah untuk Setiap Pengguna
            </li>

        </ul>

    </div>
</div>
```

</div>

@endsection

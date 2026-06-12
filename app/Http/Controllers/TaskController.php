<?php

namespace App\Http\Controllers;


use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    public function index(Request $request)
{
    $query = Auth::user()->tasks();

    if ($request->search) {

        $query->where(
            'nama_tugas',
            'like',
            '%' . $request->search . '%'
        );

    }

    if ($request->status == 'selesai') {
        $query->where('selesai', 1);
    }

    if ($request->status == 'belum') {
        $query->where('selesai', 0);
    }

    $tasks = $query->get();

    return view('tasks', compact('tasks'));
}

    public function store(Request $request)
{
    $request->validate(
        [
            'nama_tugas' => 'required|min:3'
        ],
        [
            'nama_tugas.required' => 'Nama tugas wajib diisi.',
            'nama_tugas.min' => 'Nama tugas minimal 3 karakter.'
        ]
    );

    Task::create([
        'nama_tugas' => $request->nama_tugas,
    'user_id' => Auth::id()
    ]);

    return redirect('/tasks');
}

    public function destroy($id)
{
    Task::destroy($id);

    return redirect('/tasks');
}
    public function edit($id)
{
    $task = Task::findOrFail($id);

    return view('edit-task', compact('task'));
}
    public function update(Request $request, $id)
{
    $task = Task::findOrFail($id);

    $task->update([
        'nama_tugas' => $request->nama_tugas
    ]);

    return redirect('/tasks');
}

public function selesai($id)
{
    $task = Task::findOrFail($id);

    $task->update([
        'selesai' => true
    ]);

    return redirect('/tasks');
}
}
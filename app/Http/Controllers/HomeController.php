<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
{
    $total = Task::where('user_id', Auth::id())->count();

    $selesai = Task::where('user_id', Auth::id())
        ->where('selesai', 1)
        ->count();

    $belum = Task::where('user_id', Auth::id())
        ->where('selesai', 0)
        ->count();
    
    $persen = $total > 0
    ? round(($selesai / $total) * 100)
    : 0;

    return view('home', compact(
    'total',
    'selesai',
    'belum',
    'persen'
));
}
}

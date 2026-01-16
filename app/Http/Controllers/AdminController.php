<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index(){
        $latestThreads = Thread::with(['user','category'])
            ->latest()
            ->take(10)
            ->get(['id','title','slug','user_id','category_id','created_at']);

        $latestUsers = User::latest()
            ->take(10)
            ->get(['id','name','email','created_at']);

        $stats = [
            'users' => User::count(),
            'threads' => Thread::count(),
            'categories' => Category::count(),
            'tags' => Tag::count(),
        ];

        return Inertia::render('Admin/AdminDashboard',[
            'stats' => $stats,
            'latestThreads' => $latestThreads,
            'latestUsers' => $latestUsers,
        ]);
    }

    public function show(){
        return Inertia::render('Admin/Threads/Index', [
            'threads' => Inertia::deepMerge(Thread::with('user', 'category')->filter(request(['search']))->latest()->paginate(15)),
        ]);
    }

    public function toggle(User $user){
        if($user->isAdmin == true){
            $user->isAdmin = false;
            $user->save();
        }else{
            $user->isAdmin = true;
            $user->save();
        }
        return back();
    }
}

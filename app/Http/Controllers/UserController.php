<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function show(User $user)
    {

        return inertia('Profile/ProfileDetail', [
            'user' => $user,
            'isFollow' => auth()->user()->isFollow($user),
        ]);
    }

    public function index()
    {

        return Inertia::render('Admin/Users/Index', [
            'users' => Inertia::deepMerge(User::when(request('search'), function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })->latest()->paginate(15)),
        ]);
    }
}

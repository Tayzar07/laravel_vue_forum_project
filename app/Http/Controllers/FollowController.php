<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggleFollow(User $user){
        if(auth()->user()->isFollow($user)){
            auth()->user()->unfollow($user->id);
            return back()->with('success','success unfollowing');
        }else{
            auth()->user()->follow($user->id);
            return back()->with('success','success following');
        }
    }
}

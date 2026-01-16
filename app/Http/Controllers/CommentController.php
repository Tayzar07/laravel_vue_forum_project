<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Thread;
use App\Notifications\CommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
            'thread_id' => 'required|exists:threads,id'
        ]);

        $comment = Comment::create([
            'body' => $request->body,
            'thread_id' => $request->thread_id,
            'user_id' => Auth::id()
        ]);

        //notify thread owner
        $thread = Thread::find($request->thread_id);
        if($thread->user_id !== auth()->id()){
            $thread->user->notify(new CommentNotification(($comment)));
        }

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    public function update(Request $request, Comment $comment)
    {
        // Check if user owns the comment
        if ($comment->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only edit your own comments.');
        }

        $request->validate([
            'body' => 'required|string|max:1000'
        ]);

        $comment->update([
            'body' => $request->body
        ]);

        return redirect()->back()->with('success', 'Comment updated successfully!');
    }

    public function destroy(Comment $comment)
    {
        // Check if user owns the comment
        if ($comment->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only delete your own comments.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}

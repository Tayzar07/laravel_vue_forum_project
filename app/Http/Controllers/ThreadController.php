<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Thread;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ThreadController extends Controller
{
    public function index()
    {
        return Inertia::render('Home', [
            'threads' => Inertia::deepMerge(Thread::with('user', 'category','tags')->filter(request(['category', 'tag', 'search','popular','followed']))->latest()->paginate(5)->through(function($thread){
                $thread->canAuthorize = auth()->user()?->can('canAuthorize', $thread);
                return $thread;
            }),),
            'currentFilter' => request('filter','latest'),
        ]);
}

    public  function create() {
        return Inertia::render('Threads/ThreadForm',[]);
    }

    public  function show(Thread $thread)
    {
        return Inertia::render('Threads/ThreadDetail', [
            'thread' => fn()=> $thread->load('user', 'category', 'tags'),
            'comments' => fn()=> $thread->comments()->with('user')->latest()->get()
        ]);
    }

    public function store()
    {
        request()->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|numeric|exists:categories,id',
        ]);

        $thread = new Thread();
        $thread->title = request('title');
        $thread->slug = Str::slug(request('title'));
        $thread->body = request('body');
        $thread->category_id = request('category_id');
        $thread->user_id = auth()->id();
        $thread->save();
        $thread->tags()->attach(request('tags'));
        return redirect('/')->with('success','thread created successfully');
    }

    public function destroy(Thread $thread)
    {
        $thread->delete();
        return back()->with('success','thread deleted successfully');
    }

    public function edit(Thread $thread)
    {
        return Inertia::render('Threads/ThreadForm', [
            'thread' => $thread->load('user', 'category', 'tags'),
        ]);
    }

    public function update(Thread $thread)
    {
        request()->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|numeric|exists:categories,id',
        ]);

        $thread->title = request('title');
        $thread->slug = Str::slug(request('title'));
        $thread->body = request('body');
        $thread->category_id = request('category_id');
        $thread->user_id = auth()->id();
        $thread->save();
        $thread->tags()->detach();
        $thread->tags()->attach(request('tags'));
        return redirect('/')->with('success','thread updated successfully');
    }
}

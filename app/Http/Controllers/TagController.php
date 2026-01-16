<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TagController extends Controller
{
    public function index(){
        $tags = Tag::latest()->get();
        return Inertia::render('Admin/Tags/Index',[
            'tags' => $tags,
        ]);
    }

    public function create(){
        return Inertia::render('Admin/Tags/TagForm',[]);
    }

    public function store(){
        request()->validate([
            'name'=>['required'],
            'slug' => ['required']
        ]);
        $tag = new Tag();
        $tag->name = request('name');
        $tag->slug = request('slug');
        $tag->save();
        return redirect(route('admin.tags'));
    }

    public function edit(Tag $tag){
        return Inertia::render('Admin/Tags/TagForm',[
            'tag' => $tag,
        ]);
    }

    public function update(Tag $tag){
        request()->validate([
            'name'=>['required'],
            'slug' => ['required']
        ]);
        $tag->name = request('name');
        $tag->slug = request('slug');
        $tag->save();
        return redirect(route('admin.tags'));
    }

    public function delete(Tag $tag){
        $tag->delete();
        return back();
    }
}

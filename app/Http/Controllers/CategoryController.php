<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function showCategories(){
        $categories = Category::orderBy('id','asc')
            ->get(['id','name','slug','description']);

        return Inertia::render('Admin/Categories/Index',[
            'categories' => $categories,
        ]);
    }

    public function create(){
        return Inertia::render('Admin/Categories/CategoryForm',[]);
    }

    public function edit(Category $category){
        return Inertia::render('Admin/Categories/CategoryForm',[
            'category'=>$category
        ]);
    }

    public function store(){

        request()->validate([
            'name'=> ['required'],
            'description'=>['required']
        ]);

        $category = new Category();
        $category->name = request('name');
        $category->slug = Str::slug(request('name'));
        $category->description = request('description');
        $category->save();
        return redirect(route('categories.show'));

    }

    public function update(Category $category){
        request()->validate([
            'name'=> ['required'],
            'description'=>['required']
        ]);

        $category->name = request('name');
        $category->slug = Str::slug(request('name'));
        $category->description = request('description');
        $category->save();
        return redirect(route('categories.show'));
    }

    public function delete(Category $category){
        $category->delete();
        return back();
    }
}

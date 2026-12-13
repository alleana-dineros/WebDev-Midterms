<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function blogList(Request $request){
        $query = Blog::with(['user', 'category', 'tags'])->latest();
        if ($request->filled('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('tag_name', $request->tag));
        }

        $blogs = $query->get();
        //$blogs = Blog::with('user')->latest()->get();
        return view('blog.list', compact('blogs'));
    }

    public function create(){
        $users = BlogUser::all(); 
        return view('blog.create', compact('users'));
    }

    public function blogSave(Request $request){
       $validated = $request->validate([
            'user_id'     => ['required', 'exists:blog_users,user_id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'body'        => ['required', 'string'],
        ]);

        Blog::create($validated);
       
        return redirect()->route('blog.list');
    }

    public function show($id) {
        $blog = Blog::with(['user', 'category', 'tags', 'comments.user'])->findOrFail($id);
        $users = BlogUser::all();

        return view('blog.show', compact('blog', 'users'));
   }

   public function destroy($id) {
    $blog = Blog::findOrFail($id);
    $blog->delete();

    return redirect()->route('blog.list')->with('success', 'Blog moved to Trash. ');
   }

}

<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function blogList(){
        $blogs = Blog::with('user')->latest()->get();
        return view('blog.list', compact('blogs'));
    }

    public function create(){
        $users = BlogUser::all(); 
        return view('blog.create', compact('users'));
    }

    public function blogSave(Request $request){
        Blog::create([
            'author_id' => $request->input('author_id'),
            'title' => $request->input('title'), 
            'desc' => $request->input('desc'), 
            'body'=> $request->input('body')
        ]);
       
        return redirect()->route('blog.list');
    }

}

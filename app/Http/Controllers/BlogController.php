<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function blogList(Request $request){
        
            $blogs = Blog::with(['category', 'user', 'tags'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->input('q') . '%');
            })
            ->when($request->filled('author'), function ($query) use ($request) {
                $query->where('user_id', $request->input('author'));
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->when($request->filled('tag'), function ($query) use ($request) {
                $query->whereHas('tags', fn($q) => $q->where('tag_name', $request->input('tag')));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->hasAny(['q', 'author', 'category', 'tag']) && !$request->anyFilled(['q', 'author', 'category', 'tag'])) {
            return redirect()->route('blog.list');
        }

        $users = BlogUser::all();
        $categories = Category::with('blogs')->get();
        return view('blog.list', compact('blogs', 'categories', 'users'));
    }

    public function create(){
        $users = BlogUser::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.create', compact('users', 'categories', 'tags'));
    }

    public function store(BlogRequest $request){
        $blog = Blog::create([
                'user_id' => $request->input('user_id'),
                'category_id' => $request->input('category_id'),
                'title' => $request->input('title'), 
                'description' => $request->input('description'), 
                'body'=> $request->input('body')
            ]);

        foreach ($request->input('tags', []) as $tagId) {
            BlogTag::create([
                'blog_id' => $blog->blog_id,
                'tag_id'  => $tagId,
        ]);
    }   
        return redirect()->route('blog.list');
    }

    public function edit($id) {
        $blog = Blog::findOrFail($id);
        $users = BlogUser::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.create', compact('blog', 'users', 'categories', 'tags'));
    }

    public function update(BlogRequest $request, $id) {
        $blog = Blog::findOrFail($id);

        $blog->update([
            'user_id' => $request->input('user_id'),
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'body' => $request->input('body'),
        ]);

        $blog->tags()->sync($request->input('tags', []));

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

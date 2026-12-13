<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index() {
        $deletedUsers = BlogUser::onlyTrashed()->latest('deleted-at')->get();
        $deletedBlogs = Blog::onlyTrashed()->with('user')->latest('deleted_at')->get();
        return view('trash.index', compact('deletedUsers', 'deletedBlogs'));
    }

    public function restoreUser($id) {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('trash.index')->with('success', "{$user->name} has been restored. ");
    }

    //permanent binura
    public function forceDeleteUser($id) {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        $name = $user->name;
        $user->forceDelete();
        return redirect()->route('trash.index')->with('success', "{$name} and all their blogs and comments were permanently removed.");
    }

    //ibalik ang blog sa active list waw
    public function restoreBlog($id) {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();
        return redirect()->route('trash.index')->with('success', "\"{$blog->title}\" has been restored.");
    }

    //permanent binura yung blog sa database
    public function forceDeleteBlog($id) {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $title = $blog->title;
        $blog->forceDelete();
        return redirect()->route('trash.index')->with('success', "\"{$title}\" was permanently removed.");
    }
}

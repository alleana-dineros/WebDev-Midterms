<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //save ng bagong comemnt sa spec blog
    public function store(Request $request, $blogId) {
        $blog = Blog::findOrFail($blogId);
        $validated = $request->validate([
            'user_id' => 'required|exists:blog_users,user_id',
            'comment' => 'required|string|max:255',
        ]);

        $blog->comments()->create($validated);
        return redirect()->route('blog.show', $blog->blog_id)->with('success', 'Comment posted Successfully!');
    }

    //soft delete comment
    public function destroy($id) {
        $comment = Comment::findOrFail($id);
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect()->route('blog.show', $blogId)->with('success', 'Comemnt deleted.');
    }
}

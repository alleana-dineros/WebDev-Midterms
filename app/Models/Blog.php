<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'category_id', 'title', 'description', 'body'])]

class Blog extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'blog_id';

    protected static function booted(): void
    {
        static::forceDeleting(function (Blog $blog) {
            $blog->comments()->withTrashed()->forceDelete();
            $blog->tags()->detach();
        });
    }

    public function user()
    {
        return $this->belongsTo(BlogUser::class, 'user_id', 'user_id')->withTrashed();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tags', 'blog_id', 'tag_id', 'blog_id', 'tag_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id', 'blog_id')->latest();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $table = 'blog_comments';
    protected $primaryKey = 'comment_id';
    protected $fillable = ['blog-id', 'user_id', 'comment'];

    public function blog() {
        return $this->belongsTo(Blog::class, 'blog_id', 'blog_id')->withTrashed();
    }

    public function user() {
        return $this->belongsTo(BlogUser::class, 'user-id', 'user-id')->withTrashed();
    }
}

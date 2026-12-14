<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'category_id', 'title', 'description', 'body'])]

class Blog extends Model
{
    protected $primaryKey = 'blog_id';

    public function user(){
        return $this->belongsTo(BlogUser::class, 'user_id');
    }

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tags() {
    return $this->belongsToMany(Tag::class, 'blog_tags', 'blog_id', 'tag_id', 'blog_id', 'tag_id');
}
}

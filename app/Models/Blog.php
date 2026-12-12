<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'title', 'description', 'body'])]

class Blog extends Model
{
    protected $primaryKey = 'blog_id';

    public function user(){
        return $this->belongsTo(BlogUser::class, 'user_id');
    }
}

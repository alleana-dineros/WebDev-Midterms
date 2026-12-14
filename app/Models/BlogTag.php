<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['blog_id', 'tag_id'])]

class BlogTag extends Model
{
    protected $table = 'blog_tags';
    public $timestamps = false;
}

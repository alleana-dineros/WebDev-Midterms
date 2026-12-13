<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $primaryKey = 'tag_id';
    public $timestamps = false;
    protected $fillable = ['tag_name'];

    public function blogs() {
        return $this->belongsToMany(Blog::class, 'blog-tags', 'tag_id', 'blog-id');
    }
}

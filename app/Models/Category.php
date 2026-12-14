<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category_name'])]

class Category extends Model
{
    protected $primaryKey = 'category_id';
    public $timestamps = false;

    public function blogs() {
        return $this->hasMany(Blog::class, 'category_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['author_id', 'title', 'desc', 'body'])]

class Blog extends Model
{
    public function user(){
        return $this->belongsTo(User::class, 'author_id');
    }
}

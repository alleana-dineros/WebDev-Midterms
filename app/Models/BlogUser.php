<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['user_id', 'name', 'email', 'status_id', 'created_at', 'updated_at', 'deleted_at'])]
#[Hidden(['password', 'remember_token'])]
class BlogUser extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;
    protected $table = 'blog_users';
    protected $primaryKey = 'user_id';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::forceDeleting(function (BlogUser $user) {
            $user->comments()->withTrashed()->forceDelete();
            $user->blogs()->withTrashed()->each(function ($blog) {
                $blog->comments()->withTrashed()->forceDelete();
                $blog->tags()->detach();
                $blog->forceDelete();
            });
        });
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'user_id', 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'user_id');
    }

    public function status(){
        return $this->belongsTo(Status::class, 'status_id', 'id');
    }
}

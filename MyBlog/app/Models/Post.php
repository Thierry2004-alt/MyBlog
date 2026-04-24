<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    
    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function likes(){
        return $this->hasMany(Like::class);
    }
    
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    
    public function category(){
        return $this->belongsTo(Category::class);
    }
    
    public function usersLiked(){
        return $this->belongsToMany(User::class,"likes");
    }
    
    protected $fillable = [
        'user_id', 
        'category_id',
        'title',
        'content',
        'is_published',
    ];
}

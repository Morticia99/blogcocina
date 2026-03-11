<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{   protected $table = 'recipes';
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'status',
        'image',
    ];

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function comments(){
        return $this->hasMany(Comment::class,"recipe_id");
    }
    
    public function likes(){
        return $this->hasMany(Like::class,"recipe_id");
    }
    
    public function ingredients(){
        return $this->belongsToMany(Ingredient::class,"recipe_ingredient","recipe_id","ingredient_id");
    }

    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['key', 'name', 'color', 'badge_class', 'order'];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'article_category_id', 'image_path', 'content'];

    public function articleCategory()
    {
        return $this->belongsTo(ArticleCategory::class);
    }
}

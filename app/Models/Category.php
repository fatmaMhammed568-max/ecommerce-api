<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'note',
        'image',
        'user_add_id',
        'category_id',
    ];

    // المستخدم اللي أضاف القسم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_add_id');
    }

    // القسم الأب
    public function parent()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // الأقسام الفرعية
    public function children()
    {
        return $this->hasMany(Category::class, 'category_id');
    }
     public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}

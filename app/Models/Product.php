<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'tax',
        'compare_price',
        'cost_price',
        'weight',
        'quantity',
        'dimensions',
        'main_image',
        'details',
        'features',
        'user_add_id',
        'catogery_id',
    ];

    protected $casts = [
        'price'         => 'decimal:2',
        'tax'           => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price'    => 'decimal:2',
        'weight'        => 'float',
        'quantity'      => 'integer',
        'dimensions'    => 'array',
    ];

    /* ===================== Relations ===================== */

    // المستخدم اللي أضاف المنتج
    public function userAdd()
    {
        return $this->belongsTo(User::class, 'user_add_id');
    }

    // القسم (لاحظ catogery_id)
    public function category()
    {
        return $this->belongsTo(Category::class, 'catogery_id');
    }

    // صور المنتج (لو عندك جدول product_images)
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    // الفاريانت (لو مستخدمها)
    // public function variants()
    // {
    //     return $this->hasMany(ProductVariant::class, 'product_id');
    // }
}

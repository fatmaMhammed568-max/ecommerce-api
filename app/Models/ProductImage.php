<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    // اسم الجدول في قاعدة البيانات
    protected $table = 'product_images';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'user_add_id',
        'product_id',
        'url',
        'alt_text',
        'sort_order',
    ];

    // تحويل أنواع البيانات تلقائياً
    protected $casts = [
        'sort_order' => 'integer',
    ];

    /* ==================== Relations ==================== */

    // المستخدم الذي أضاف الصورة
    public function userAdd()
    {
        return $this->belongsTo(User::class, 'user_add_id');
    }

    // المنتج المرتبط بالصورة
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

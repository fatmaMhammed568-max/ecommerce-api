<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // اسم الجدول في قاعدة البيانات
    protected $table = 'order_items';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'quantity',
        'unit_price',
        'subtotal',
        'notes',
    ];

    // تحويل أنواع البيانات تلقائياً
    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /* ==================== Relations ==================== */

    // الطلب المرتبط بهذه الأصناف
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    // المنتج المرتبط بالعنصر
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // المستخدم الذي أضاف العنصر (اختياري حسب مشروعك)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

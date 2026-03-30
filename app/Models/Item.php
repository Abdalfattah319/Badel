<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory; // يتيح استخدام الفكتوري لإنشاء بيانات تجريبية

    protected $fillable = [ // الحقول التي يمكن تعبئتها مباشرة
        'name', // اسم السلعة
        'description', // وصف السلعة
        'image', // رابط الصورة
        'condition', // حالة السلعة
        // 'user_id', // معرف مالك السلعة
    ];

        public function user() // علاقة السلعة بالمستخدم (كل سلعة لها مالك واحد)
        {
            return $this->belongsTo(User::class, 'user_id');
        }

        public function offeredInSwaps() // علاقة تربط السلعة بالطلبات التي عُرضت فيها
        {
            return $this->hasMany(SwapRequest::class, 'offered_item_id');
        }

        public function requestedInSwaps() // علاقة تربط السلعة بالطلبات التي طُلبت فيها
        {
            return $this->hasMany(SwapRequest::class, 'requested_item_id');
        }
}

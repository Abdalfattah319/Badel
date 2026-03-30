<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    use HasFactory; // يتيح استخدام الفكتوري

    protected $fillable = [ // الحقول التي يمكن تعبئتها
        'offered_item_id', // السلعة المعروضة
        'requested_item_id', // السلعة المطلوبة
        'requester_id', // مقدم الطلب
        'status', // حالة الطلب
    ];

        public function offeredItem() // علاقة الطلب بالسلعة المعروضة (كل طلب مرتبط بسلعة معروضة)
        {
            return $this->belongsTo(Item::class, 'offered_item_id');
        }

        public function requestedItem() // علاقة الطلب بالسلعة المطلوبة (كل طلب مرتبط بسلعة مطلوبة)
        {
            return $this->belongsTo(Item::class, 'requested_item_id');
        }

        public function requester() // علاقة الطلب بالمستخدم مقدم الطلب
        {
            return $this->belongsTo(User::class, 'requester_id');
        }
}

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('swap_requests', function (Blueprint $table) {
            $table->id(); // معرف الطلب
            $table->foreignId('offered_item_id')->constrained('items')->onDelete('cascade'); // السلعة المعروضة
            $table->foreignId('requested_item_id')->constrained('items')->onDelete('cascade'); // السلعة المطلوبة
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade'); // مقدم الطلب
            $table->string('status')->default('pending'); // حالة الطلب
            $table->timestamps(); // وقت الإنشاء والتحديث
        });
    }

    public function down()
    {
        Schema::dropIfExists('swap_requests'); // حذف الجدول عند التراجع
    }
};

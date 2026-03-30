<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id(); // معرف السلعة
            $table->string('name'); // اسم السلعة
            $table->text('description')->nullable(); // وصف السلعة
            $table->string('image')->nullable(); // رابط الصورة
            $table->string('condition')->default('used'); // حالة السلعة
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // معرف مالك السلعة
            $table->timestamps(); // وقت الإنشاء والتحديث
        });
    }

    public function down()
    {
        Schema::dropIfExists('items'); // حذف الجدول عند التراجع
    }
};

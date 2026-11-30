<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();

            #كاتبة في الكود في أكتر من مكان إن مدة انتهاء الطلب غير المدفوع هي 30 دقيقة، أو نسبة العمولة الافتراضية 10%. لو حبيتِ تغيّري الرقم ده بعد الإطلاق، من جدول settings هتعدّلي القيمة من لوحة الإدارة في ثانية من غير ما تفتحي الكود أو ترفعي تحديث جديد (Deploy).
        });  
    }
    
     
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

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
        Schema::create('orders', function (Blueprint $table) {
          $table->id();

        // حالات الطلب (Enum)
        $table->enum('status', ['Pending', 'Delivered', 'Out for delivery', 'Canceled', 'Accepted'])->default('Pending');

        // ربط المستخدم (Foreign Key)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // ربط العنوان (تصحيح: الربط مع جدول locations وليس brands)
        $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');

        $table->double('total_price', 12, 2);
        $table->string('date_of_delivery')->nullable(); // جعلته قابل للإهمال في البداية
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

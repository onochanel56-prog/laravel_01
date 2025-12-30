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
        Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('type');      // ເກັບປະເພດ: notice ຫຼື ads
        $table->string('title');     // ເກັບຫົວຂໍ້
        $table->text('content')->nullable(); // ເກັບເນື້ອຫາ (nullable ຄືອະນຸຍາດໃຫ້ຫວ່າງໄດ້)
        $table->string('image')->nullable();   // ເກັບຊື່ຮູບພາບ
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

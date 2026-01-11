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
        Schema::create('properties', function (Blueprint $table) {
           
            $table->id(); // primary key 

            $table->string('title'); // اسم العقار
            $table->string('governorate');//المحافظه
            $table->string('area');//المنطقه
            $table->decimal('price',10,2);//السعر
            $table->string('status');//الحاله 
            $table->text('description')->nullable();// وصف اختياري
      
      
      $table->timestamps();// creater . update
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};

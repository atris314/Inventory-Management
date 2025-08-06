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
            $table->string('company_name');
            $table->enum('order_type',['0','1'])->default(0)->comment('0=>import , 1=>export');
            $table->string('order_date');
            $table->enum('status',['0','1','2','3'])->default(0)->comment('0=>pending ,1=>processing ,2=>approved , 3=>shipped');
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

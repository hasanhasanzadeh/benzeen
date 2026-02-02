<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('fuel_type')->default('بنزین'); // بنزین، گازۆڵ، etc
            $table->decimal('capacity', 12, 2); // لیتەر
            $table->decimal('current_quantity', 12, 2)->default(0);
            $table->decimal('min_threshold', 12, 2)->default(0)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanks');
    }
};

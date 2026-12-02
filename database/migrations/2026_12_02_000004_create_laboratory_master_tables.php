<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_tanks', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['cpo', 'kernel']);
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['category', 'name']);
        });

        Schema::create('quality_standards', function (Blueprint $table) {
            $table->id();
            $table->string('parameter')->unique();
            $table->decimal('maximum_value', 10, 4);
            $table->string('unit', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_standards');
        Schema::dropIfExists('lab_tanks');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dt_table_preferences', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('table_class');
            $table->unsignedInteger('page_size');
            $table->primary(['user_id', 'table_class']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dt_table_preferences');
    }
};

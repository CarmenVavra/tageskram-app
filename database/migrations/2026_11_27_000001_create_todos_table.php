<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->dateTime('starts_at')->nullable();
            $table->boolean('start_has_time')->default(false);
            $table->dateTime('due_at')->nullable();
            $table->boolean('due_has_time')->default(false);
            $table->dateTime('completed_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopping_items', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->string('quantity')->nullable();
            $table->unsignedInteger('price_cents')->nullable();
            $table->dateTime('completed_at')->nullable()->index();
            $table->dateTime('booked_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_items');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            // one-to-many: a user has many orders
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('shipping_address');
            $table->decimal('total', 10, 2)->default(0);
            $table->string('status', 20)->default('pending')->index(); // pending|paid|shipped|cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

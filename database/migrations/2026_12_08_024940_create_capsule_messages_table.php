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
        Schema::create('capsule_messages', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name', 100);
            $table->string('relation', 50)->nullable();
            $table->text('message');
            $table->boolean('is_time_locked')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capsule_messages');
    }
};

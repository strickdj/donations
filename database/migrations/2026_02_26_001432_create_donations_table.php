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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id');
            $table->foreignId('campaign_id')->nullable();
            $table->integer('amount'); // in cents
            $table->enum('method', ['CARD', 'CHECK', 'CASH']);
            $table->timestamp('received_at');
            $table->timestamp('updated_at');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->index('received_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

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
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // email, phone, address, whatsapp, etc.
            $table->string('value'); // The actual contact value
            $table->string('label')->nullable(); // Display label (e.g., "Main Office", "Support")
            $table->string('icon')->nullable(); // Icon class or path
            $table->integer('display_order')->default(0); // Order for display
            $table->boolean('is_active')->default(true); // Active/inactive status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};

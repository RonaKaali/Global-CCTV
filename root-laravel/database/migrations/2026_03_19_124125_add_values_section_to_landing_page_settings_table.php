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
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // Values / Why Choose Us Section
            $table->string('values_title')->nullable();
            $table->string('values_subtitle')->nullable();
            $table->text('values_commitment')->nullable();
            
            // Value items (6 items)
            for ($i = 1; $i <= 6; $i++) {
                $table->string("values_item_{$i}_title")->nullable();
                $table->text("values_item_{$i}_desc")->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'values_title',
                'values_subtitle',
                'values_commitment',
                'values_item_1_title',
                'values_item_1_desc',
                'values_item_2_title',
                'values_item_2_desc',
                'values_item_3_title',
                'values_item_3_desc',
                'values_item_4_title',
                'values_item_4_desc',
                'values_item_5_title',
                'values_item_5_desc',
                'values_item_6_title',
                'values_item_6_desc',
            ]);
        });
    }
};

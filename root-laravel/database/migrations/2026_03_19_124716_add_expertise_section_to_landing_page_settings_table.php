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
            // Expertise Section
            $table->string('expertise_title')->nullable();
            $table->string('expertise_subtitle')->nullable();
            $table->text('expertise_commitment')->nullable();
            
            // Expertise items (3 items)
            for ($i = 1; $i <= 3; $i++) {
                $table->string("expertise_item_{$i}_icon")->nullable();
                $table->string("expertise_item_{$i}_title")->nullable();
                $table->text("expertise_item_{$i}_desc")->nullable();
                $table->string("expertise_item_{$i}_techs")->nullable(); // Comma-separated tech list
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
                'expertise_title',
                'expertise_subtitle',
                'expertise_commitment',
                'expertise_item_1_icon',
                'expertise_item_1_title',
                'expertise_item_1_desc',
                'expertise_item_1_techs',
                'expertise_item_2_icon',
                'expertise_item_2_title',
                'expertise_item_2_desc',
                'expertise_item_2_techs',
                'expertise_item_3_icon',
                'expertise_item_3_title',
                'expertise_item_3_desc',
                'expertise_item_3_techs',
            ]);
        });
    }
};

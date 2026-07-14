<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Restructure settings table
        Schema::table('settings', function (Blueprint $table) {
            // Drop all existing columns except id, created_at, updated_at
            $columns = DB::select('DESCRIBE settings');
            foreach ($columns as $column) {
                if (!in_array($column->Field, ['id', 'created_at', 'updated_at'])) {
                    $table->dropColumn($column->Field);
                }
            }
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->string('key', 191)->unique()->after('id');
            $table->longText('value')->nullable()->after('key');
        });

        // Restructure landing_page_settings table
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // Drop all existing columns except id, created_at, updated_at
            $columns = DB::select('DESCRIBE landing_page_settings');
            foreach ($columns as $column) {
                if (!in_array($column->Field, ['id', 'created_at', 'updated_at'])) {
                    $table->dropColumn($column->Field);
                }
            }
        });

        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->string('key', 191)->unique()->after('id');
            $table->longText('value')->nullable()->after('key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['key', 'value']);
            // Recreate original columns
            $table->string('site_name')->nullable();
            $table->string('site_tagline')->nullable();
            $table->text('site_description')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('logo_footer')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('github')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('meta_author')->nullable();
            $table->string('og_image')->nullable();
            $table->string('twitter_card')->nullable();
            $table->string('google_analytics_id')->nullable();
            $table->text('google_tag_manager')->nullable();
            $table->text('facebook_pixel')->nullable();
            $table->string('timezone')->nullable();
            $table->string('date_format')->nullable();
            $table->string('currency')->nullable();
            $table->string('language')->nullable();
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();
            $table->text('header_code')->nullable();
            $table->text('footer_code')->nullable();
        });

        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->dropColumn(['key', 'value']);
            // Recreate original columns
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_cta_text')->nullable();
            $table->string('hero_cta_link')->nullable();
            $table->string('hero_background')->nullable();
            $table->string('about_title')->nullable();
            $table->string('about_subtitle')->nullable();
            $table->text('about_description')->nullable();
            $table->string('about_feature_1_title')->nullable();
            $table->string('about_feature_1_desc')->nullable();
            $table->string('about_feature_2_title')->nullable();
            $table->string('about_feature_2_desc')->nullable();
            $table->string('about_feature_3_title')->nullable();
            $table->string('about_feature_3_desc')->nullable();
            $table->string('about_feature_4_title')->nullable();
            $table->string('about_feature_4_desc')->nullable();
            $table->string('cta_title')->nullable();
            $table->string('cta_subtitle')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('cta_button_link')->nullable();
            $table->string('services_title')->nullable();
            $table->string('services_subtitle')->nullable();
            $table->string('services_cta_title')->nullable();
            $table->text('services_cta_description')->nullable();
            $table->string('technologies_title')->nullable();
            $table->string('technologies_subtitle')->nullable();
            $table->string('technologies_commitment')->nullable();
            $table->text('technologies_cta_description')->nullable();
            $table->string('portfolio_title')->nullable();
            $table->string('portfolio_subtitle')->nullable();
            $table->string('portfolio_cta_title')->nullable();
            $table->text('portfolio_cta_description')->nullable();
            $table->text('portfolio_team_description')->nullable();
            $table->string('blog_title')->nullable();
            $table->string('blog_subtitle')->nullable();
            $table->string('blog_cta_title')->nullable();
            $table->text('blog_cta_description')->nullable();
            $table->string('home_cta_badge')->nullable();
            $table->string('home_cta_title')->nullable();
            $table->text('home_cta_description')->nullable();
            $table->string('home_cta_button_text')->nullable();
            $table->string('home_cta_phone')->nullable();
            $table->string('home_cta_stat_1_value')->nullable();
            $table->string('home_cta_stat_1_label')->nullable();
            $table->string('home_cta_stat_2_value')->nullable();
            $table->string('home_cta_stat_2_label')->nullable();
            $table->string('home_cta_stat_3_value')->nullable();
            $table->string('home_cta_stat_3_label')->nullable();
            $table->string('about_page_title')->nullable();
            $table->text('about_page_description')->nullable();
            $table->text('about_page_content')->nullable();
            $table->string('contact_page_title')->nullable();
            $table->string('contact_page_subtitle')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('contact_address')->nullable();
        });
    }
};

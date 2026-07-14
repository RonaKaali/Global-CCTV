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
            // Services Section
            $table->string('services_title')->nullable()->after('cta_button_link');
            $table->string('services_subtitle')->nullable()->after('services_title');
            $table->string('services_cta_title')->nullable()->after('services_subtitle');
            $table->text('services_cta_description')->nullable()->after('services_cta_title');
            
            // Technologies Section
            $table->string('technologies_title')->nullable()->after('services_cta_description');
            $table->string('technologies_subtitle')->nullable()->after('technologies_title');
            $table->string('technologies_commitment')->nullable()->after('technologies_subtitle');
            $table->text('technologies_cta_description')->nullable()->after('technologies_commitment');
            
            // Portfolio Section
            $table->string('portfolio_title')->nullable()->after('technologies_cta_description');
            $table->string('portfolio_subtitle')->nullable()->after('portfolio_title');
            $table->string('portfolio_cta_title')->nullable()->after('portfolio_subtitle');
            $table->text('portfolio_cta_description')->nullable()->after('portfolio_cta_title');
            $table->text('portfolio_team_description')->nullable()->after('portfolio_cta_description');
            
            // Blog Section
            $table->string('blog_title')->nullable()->after('portfolio_team_description');
            $table->string('blog_subtitle')->nullable()->after('blog_title');
            $table->string('blog_cta_title')->nullable()->after('blog_subtitle');
            $table->text('blog_cta_description')->nullable()->after('blog_cta_title');
            
            // Home CTA Section
            $table->string('home_cta_badge')->nullable()->after('blog_cta_description');
            $table->string('home_cta_title')->nullable()->after('home_cta_badge');
            $table->text('home_cta_description')->nullable()->after('home_cta_title');
            $table->string('home_cta_button_text')->nullable()->after('home_cta_description');
            $table->string('home_cta_phone')->nullable()->after('home_cta_button_text');
            $table->string('home_cta_stat_1_value')->nullable()->after('home_cta_phone');
            $table->string('home_cta_stat_1_label')->nullable()->after('home_cta_stat_1_value');
            $table->string('home_cta_stat_2_value')->nullable()->after('home_cta_stat_1_label');
            $table->string('home_cta_stat_2_label')->nullable()->after('home_cta_stat_2_value');
            $table->string('home_cta_stat_3_value')->nullable()->after('home_cta_stat_2_label');
            $table->string('home_cta_stat_3_label')->nullable()->after('home_cta_stat_3_value');
            
            // About Page
            $table->string('about_page_title')->nullable()->after('home_cta_stat_3_label');
            $table->text('about_page_description')->nullable()->after('about_page_title');
            $table->text('about_page_content')->nullable()->after('about_page_description');
            
            // Contact Page
            $table->string('contact_page_title')->nullable()->after('about_page_content');
            $table->string('contact_page_subtitle')->nullable()->after('contact_page_title');
            $table->string('contact_email')->nullable()->after('contact_page_subtitle');
            $table->string('contact_phone')->nullable()->after('contact_email');
            $table->text('contact_address')->nullable()->after('contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'services_title',
                'services_subtitle',
                'services_cta_title',
                'services_cta_description',
                'technologies_title',
                'technologies_subtitle',
                'technologies_commitment',
                'technologies_cta_description',
                'portfolio_title',
                'portfolio_subtitle',
                'portfolio_cta_title',
                'portfolio_cta_description',
                'portfolio_team_description',
                'blog_title',
                'blog_subtitle',
                'blog_cta_title',
                'blog_cta_description',
                'home_cta_badge',
                'home_cta_title',
                'home_cta_description',
                'home_cta_button_text',
                'home_cta_phone',
                'home_cta_stat_1_value',
                'home_cta_stat_1_label',
                'home_cta_stat_2_value',
                'home_cta_stat_2_label',
                'home_cta_stat_3_value',
                'home_cta_stat_3_label',
                'about_page_title',
                'about_page_description',
                'about_page_content',
                'contact_page_title',
                'contact_page_subtitle',
                'contact_email',
                'contact_phone',
                'contact_address',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builders', function (Blueprint $table) {
            $table->text('intro')->nullable()->after('logo_path');
            $table->string('years_experience')->default('18+ Yrs')->after('intro');
            $table->string('sqft_delivered')->default('4.2M')->after('years_experience');
            $table->string('happy_families')->default('1,400+')->after('sqft_delivered');
            $table->json('benefits')->nullable()->after('happy_families');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->longText('overview')->nullable()->after('summary');
            $table->json('highlights')->nullable()->after('overview');
            $table->json('gallery_images')->nullable()->after('highlights');
        });
    }

    public function down(): void
    {
        Schema::table('builders', fn (Blueprint $table) => $table->dropColumn(['intro', 'years_experience', 'sqft_delivered', 'happy_families', 'benefits']));
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn(['overview', 'highlights', 'gallery_images']));
    }
};

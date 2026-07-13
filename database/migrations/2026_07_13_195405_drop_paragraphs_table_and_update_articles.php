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
        // Drop the paragraphs table
        Schema::dropIfExists('paragraphs');

        // Add the new content column to the articles table
        Schema::table('articles', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the articles table
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('content');
        });

        // Recreate the paragraphs table
        Schema::create('paragraphs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');
            $table->text('content');
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }
};

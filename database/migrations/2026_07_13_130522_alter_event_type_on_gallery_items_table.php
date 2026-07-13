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
        // For MariaDB/MySQL, changing an enum is tricky with doctrine/dbal, 
        // so we'll just run an ALTER TABLE statement directly or use string method.
        // Changing to string removes the enum constraint.
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->string('event_type')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery_items', function (Blueprint $table) {
            // Can't reliably revert to specific enum without knowing all data is valid.
            $table->string('event_type')->change();
        });
    }
};

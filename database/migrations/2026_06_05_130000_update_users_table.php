<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->dropColumn('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('email');
            $table->string('first_name')->after('password');
            $table->string('last_name')->after('first_name');
            $table->string('phone_number')->nullable()->after('last_name');
            $table->string('image')->nullable()->after('phone_number');
            $table->boolean('is_admin')->default(false)->after('image');
            $table->boolean('is_staff')->default(false)->after('is_admin');
            $table->boolean('is_active')->default(true)->after('is_staff');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'first_name', 'last_name', 'phone_number', 'image', 'is_admin', 'is_staff', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('role')->default('user')->after('password');
        });
    }
};

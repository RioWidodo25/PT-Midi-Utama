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
        Schema::table('users', function (Blueprint $table) {
            // Add NIK field - unique identifier for login
            $table->string('nik', 20)->unique()->nullable()->after('id');
            
            // Add PIN field - 6 digit PIN for authentication
            $table->string('pin', 255)->nullable()->after('password'); // Will be hashed
            
            // Add role field - 'admin' or 'user'
            $table->enum('role', ['admin', 'user'])->default('user')->after('pin');
            
            // Make email nullable since we use NIK for login
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'pin', 'role']);
            $table->string('email')->nullable(false)->change();
        });
    }
};

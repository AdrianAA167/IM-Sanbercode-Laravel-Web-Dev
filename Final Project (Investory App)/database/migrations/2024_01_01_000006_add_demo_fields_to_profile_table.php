<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom dari form demo (Tugas 12) ke tabel profile.
     */
    public function up(): void
    {
        Schema::table('profile', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('user_id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable()->after('last_name');
            $table->string('nationality')->nullable()->after('gender');
            $table->json('languages')->nullable()->after('nationality');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'gender', 'nationality', 'languages']);
        });
    }
};

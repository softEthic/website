<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Skills picked at registration have no proficiency yet; members set it
     * later in their profile (AUTH-REG-04).
     */
    public function up(): void
    {
        Schema::table('user_skills', function (Blueprint $table) {
            $table->string('proficiency')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_skills', function (Blueprint $table) {
            $table->string('proficiency')->nullable(false)->change();
        });
    }
};

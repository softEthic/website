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
        Schema::create('volunteer_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('contribution_idea')->nullable();
            $table->boolean('commits_extra_time')->default(false);
            $table->boolean('attends_meetups')->default(false);
            $table->string('preferred_times', 500)->nullable();
            $table->unsignedTinyInteger('availability_hours_per_week')->nullable();
            $table->string('commitment_duration')->nullable();
            $table->text('education_background')->nullable();
            $table->text('professional_experience')->nullable();
            $table->text('previous_volunteer_experience')->nullable();
            $table->text('mission_interest')->nullable();
            $table->json('impact_teams')->nullable();
            $table->string('impact_team_other')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_applications');
    }
};

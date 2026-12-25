<?php

use App\Enums\ProjectStatus;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('key', 10)->unique();
            $table->string('name');
            $table->text('objective');
            $table->unsignedSmallInteger('team_size');
            $table->unsignedSmallInteger('duration_weeks');
            $table->boolean('has_external_customer')->default(false);
            $table->boolean('has_contract')->default(false);
            $table->string('criticality')->index();
            $table->string('suggested_profile');
            $table->string('profile')->index();
            $table->string('status')->default(ProjectStatus::Draft->value)->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

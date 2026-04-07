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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('category'); // e.g. Seminar, Workshop, Competition
            $table->string('level'); // e.g. Internal, Regional, National, International
            $table->enum('status', ['DRAFT', 'SUBMITTED', 'UNDER_REVIEW', 'APPROVED', 'REJECTED', 'PUBLISHED', 'COMPLETED', 'CANCELLED'])->default('DRAFT');
            $table->string('thumbnail')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('event_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('location');
            $table->json('speakers')->nullable();
            $table->decimal('cost', 15, 2)->default(0);
            $table->integer('quota')->default(0);
            $table->dateTime('registration_deadline');
            $table->timestamps();
        });

        Schema::create('event_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->string('targetable_type')->nullable(); // Fakultas or Prodi
            $table->unsignedBigInteger('targetable_id')->nullable();
            $table->json('extra')->nullable(); // e.g. {"semester": [1,2], "angkatan": ["2023"]}
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_targets');
        Schema::dropIfExists('event_details');
        Schema::dropIfExists('events');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** What visitors send us. Deleting a company or program is blocked while it still has records here. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->text('notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_page')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index('created_at');
        });

        Schema::create('academy_programs', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('track')->nullable();
            $table->string('duration')->nullable();
            $table->string('mode', 20);
            $table->date('intake_date')->nullable();
            $table->boolean('is_open')->default(false);
            $table->json('description')->nullable();
            $table->timestamps();
        });

        Schema::create('academy_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('program_id')->constrained('academy_programs')->restrictOnDelete();
            $table->string('full_name');
            $table->string('phone', 20);
            $table->string('email');
            $table->string('gender', 20)->nullable();
            $table->string('region');
            $table->string('institution');
            $table->string('course');
            $table->unsignedSmallInteger('graduation_year');
            $table->text('motivation');
            $table->string('cv_path');
            $table->string('status', 20)->default('received');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['program_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_applications');
        Schema::dropIfExists('academy_programs');
        Schema::dropIfExists('enquiries');
    }
};

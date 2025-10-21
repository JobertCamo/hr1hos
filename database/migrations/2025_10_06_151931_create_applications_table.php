<?php

use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Job::class);
            $table->string('resumePath');
            $table->text('coverLetter');
            $table->string('education');
            $table->string('expectedSalary');
            $table->string('availability');
            $table->datetime('interview')->nullable();
            $table->string('interviewer')->nullable();
            $table->enum('status', ['Received', 'Interview', 'Passed Screening', 'Rejected','Hired', 'Job Offer', 'Failed Screening'])->default('Received');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

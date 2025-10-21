<?php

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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('jobTitle');
            $table->string('location');
            $table->enum('department', ['Nursing', 'Pharmacy', 'Administration', 'Radiology', 'Medical', 'Housekeeping', 'IT', 'Finance', 'HR']);
            $table->enum('jobType', ['Full-Time', 'Part-Time', 'Contract']);
            $table->text('requirements');
            $table->string('workSetup');
            $table->string('salaryRange');
            $table->text('description');
            $table->string('status')->default('published');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};

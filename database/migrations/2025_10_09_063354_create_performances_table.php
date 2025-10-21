<?php

use App\Models\Newhire;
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
        Schema::create('performances', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Newhire::class)->constrained()->cascadeOnDelete();
            $table->string('work_quality');
            $table->string('productivity');
            $table->string('technical_skill');
            $table->string('initiative');
            $table->string('problem_solving');
            $table->string('dependability');
            $table->string('willingness');
            $table->string('teamwork');
            $table->string('adaptability');
            $table->string('clarity');
            $table->string('listening');
            $table->string('responsiveness');
            $table->text('overall_comments');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performances');
    }
};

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
        Schema::create('students', function (Blueprint $table) {
            $table->id('student_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('student_name',100);
            $table->string('student_course',100);
             $table->string('phone', 20)->nullable();
        $table->date('dob')->nullable();
        $table->string('gender')->nullable();
        $table->string('semester', 20)->nullable();
        $table->string('roll_no', 50)->nullable();
        $table ->string('address')->nullable();
        $table ->string('photo')->nullable();
         $table->timestamps();
         $table->softDeletes('deleted_at', precision: 0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

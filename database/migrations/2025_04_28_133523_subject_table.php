<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id('SubjectID');

            $table->foreignId('StrandID')->nullable();
            $table->foreign('StrandID')->references('StrandID')->on('strands')->onDelete('cascade');

            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->enum('preferred_room_type', ['Classroom', 'Computer Lab', 'Science Lab', 'Cookery Lab']);

            $table->enum('subject_type', ['Core', 'Elective'])->default('Core');
            $table->enum('Grade_Level', ['Grade 11', 'Grade 12', 'Both'])->default('Both');
            $table->enum('Semester', ['1st Semester', '2nd Semester', 'Both'])->default('Both');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};

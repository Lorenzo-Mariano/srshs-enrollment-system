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
        Schema::table('student_registration', function (Blueprint $table) {
            // Pinapadadag ni Ma'am Ivy
            $table->string('LRN')->unique()->first();
            $table->boolean('is_4ps')->default(false);
            $table->enum('semester', ['1st Semester', '2nd Semester']);

            // Update Guardian stuff
            $table->string('father_first_name')->nullable();
            $table->string('father_last_name')->nullable();
            $table->string('father_middle_name')->nullable();

            $table->string('mother_first_name')->nullable();
            $table->string('mother_last_name')->nullable();
            $table->string('mother_middle_name')->nullable();

            $table->string('guardian_first_name')->nullable();
            $table->string('guardian_last_name')->nullable();
            $table->string('guardian_middle_name')->nullable();

            // Address
            $table->string('province_code', 10);
            $table->string('city_code', 10);
            $table->string('brgy_code', 10);

            $table->foreign('province_code')
                ->references('province_code')
                ->on('provinces')
                ->onDelete('cascade');

            $table->foreign('city_code')
                ->references('city_code')
                ->on('cities')
                ->onDelete('cascade');

            $table->foreign('brgy_code')
                ->references('brgy_code')
                ->on('barangays')
                ->onDelete('cascade');

            $table->string('house_num')->nullable();
            $table->string('street')->nullable();

            // for returning learners
            $table->boolean('is_returning_learner')->nullable();
            $table->enum('LastGradeLevel', [10, 11])->nullable();
            $table->year('school_year_start')->nullable();
            $table->year('school_year_end')->nullable();

            // school id of last school attended (let's import that too)
            $table->foreignId('last_school_attended')->nullable();
            $table->foreign('last_school_attended')->references('beis_id')->on('schools');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registration', function (Blueprint $table) {
            $table->dropForeign(['province_code']);
            $table->dropForeign(['city_code']);
            $table->dropForeign(['brgy_code']);
            $table->dropForeign(['last_school_attended']);

            $table->dropColumn([
                'LRN',
                'is_4ps',
                'semester',
                'father_first_name',
                'father_last_name',
                'father_middle_name',
                'mother_first_name',
                'mother_last_name',
                'mother_middle_name',
                'guardian_first_name',
                'guardian_last_name',
                'guardian_middle_name',
                'province_code',
                'city_code',
                'brgy_code',
                'house_num',
                'street',
                'is_returning_learner',
                'LastGradeLevel',
                'school_year_start',
                'school_year_end',
                'last_school_attended',
            ]);
        });
    }
};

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
            $table->enum('guardian_relation', ['Grandparent', 'Aunt', 'Uncle', 'Sibling', 'Relative', 'Other'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registration', function (Blueprint $table) {
            $table->dropColumn('guardian_relation');
        });
    }
};

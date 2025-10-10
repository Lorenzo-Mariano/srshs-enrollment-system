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
        Schema::create('schools', function (Blueprint $table) {
            $table->unsignedBigInteger('beis_id')->primary();
            $table->string('region');
            $table->string('division');
            $table->string('district')->nullable();
            $table->string('school_name');
            $table->string('street_address')->nullable();
            $table->string('municipality')->nullable();
            $table->string('legislative_district')->nullable();
            $table->string('barangay')->nullable();
            $table->string('sector')->nullable();
            $table->string('urban_rural')->nullable();
            $table->string('subclassification')->nullable();
            $table->string('curricular_offering')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};

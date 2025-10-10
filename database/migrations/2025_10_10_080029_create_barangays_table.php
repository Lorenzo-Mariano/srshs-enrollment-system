<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangays', function (Blueprint $table) {
            $table->string('brgy_code', 15)->primary();
            $table->string('brgy_name', 100);
            $table->string('city_code', 10);
            $table->string('province_code', 10);
            $table->string('region_code', 10)->nullable();

            $table->foreign('city_code')
                ->references('city_code')
                ->on('cities')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('province_code')
                ->references('province_code')
                ->on('provinces')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangays');
    }
};

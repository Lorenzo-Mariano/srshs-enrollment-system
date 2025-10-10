<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->string('city_code', 10)->primary();
            $table->string('city_name', 100);
            $table->string('province_code', 10);
            $table->string('psgc_code', 15)->nullable();
            $table->string('region_desc', 20)->nullable();

            $table->foreign('province_code')
                ->references('province_code')
                ->on('provinces')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};

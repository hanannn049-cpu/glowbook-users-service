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
    Schema::create('working_hours', function (Blueprint $table) {
        $table->id();

        $table->foreignId('beautician_id')
              ->constrained('beautician_profiles')
              ->cascadeOnDelete();

        $table->string('day');
        $table->time('start_time');
        $table->time('end_time');

        $table->unique(['beautician_id', 'day']);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('working_hours');
    }
};

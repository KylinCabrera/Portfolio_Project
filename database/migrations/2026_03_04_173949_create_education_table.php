<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('institution'); // Matches 'University of St. LaSalle...'
            $table->string('degree');      // Matches 'Bachelor of Science...'
            $table->string('major');       // Matches 'Game Development'
            $table->string('years');       // Matches '2022 - 2026'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
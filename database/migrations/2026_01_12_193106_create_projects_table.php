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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // 1. Add the foreign key for the user
            // 'constrained()' automatically assumes the 'users' table and 'id' column
            // 'cascadeOnDelete()' ensures projects are deleted if the user is deleted
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('name'); // Changed 'String' to 'string' (best practice)
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

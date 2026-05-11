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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('task_name');
            $table->string('category')->default('General');
            $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');
            $table->enum('status', ['todo', 'in_progress', 'completed', 'submitted'])->default('todo');
            $table->boolean('is_starred')->default(false);
            $table->date('deadline')->nullable();
            $table->softDeletes(); // Section 7.8: Enables the "Vault" functionality
            $table->timestamps();
        }); // <-- Fixed: Closes the Schema::create closure
    } // <-- Fixed: Closes the up() function

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
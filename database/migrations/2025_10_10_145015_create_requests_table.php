<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title'); // Judul request
            $table->string('category'); // Software / Hardware / Network / Lainnya
            $table->text('description'); // Deskripsi masalah
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Rejected'])->default('Pending');
            $table->enum('priority', ['Low', 'Medium', 'High'])->default('Low');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('request_logs');
        Schema::dropIfExists('requests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('asset_no');
            $table->string('status');
            $table->string('priority');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_models');
    }
};

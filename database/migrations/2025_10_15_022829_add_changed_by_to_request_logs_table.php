<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('request_logs', 'changed_by')) {
                $table->unsignedBigInteger('changed_by')->nullable()->after('request_id');
                $table->foreign('changed_by')->references('id')->on('users')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('request_logs', function (Blueprint $table) {
            if (Schema::hasColumn('request_logs', 'changed_by')) {
                $table->dropForeign(['changed_by']);
                $table->dropColumn('changed_by');
            }
        });
    }
};

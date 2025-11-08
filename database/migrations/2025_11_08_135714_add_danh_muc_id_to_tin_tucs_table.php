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
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->unsignedBigInteger('danh_muc_id')->nullable()->after('id');
            $table->foreign('danh_muc_id')->references('id')->on('danh_mucs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->dropForeign(['danh_muc_id']);
            $table->dropColumn('danh_muc_id');
        });
    }
};

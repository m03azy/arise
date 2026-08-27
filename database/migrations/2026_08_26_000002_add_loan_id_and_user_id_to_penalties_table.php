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
        Schema::table('penalties', function (Blueprint $table) {
            $table->foreignId('loan_id')->nullable()->after('id')->constrained('loans')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->after('loan_id')->constrained('users')->onDelete('cascade');
            $table->unsignedInteger('penalty_cycle')->nullable()->after('status');
        });

        // Make member_id nullable for direct user loan penalties
        if (Schema::hasColumn('penalties', 'member_id')) {
            Schema::table('penalties', function (Blueprint $table) {
                $table->foreignId('member_id')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->dropForeign(['loan_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn(['loan_id', 'user_id', 'penalty_cycle']);
        });
    }
};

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
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'reversed')) {
                $table->boolean('reversed')->default(false)->after('recorded_by');
            }
            
            // Also change transaction_type to string to allow 'reversal' and other future types
            $table->string('transaction_type')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'reversed')) {
                $table->dropColumn('reversed');
            }
        });
    }
};

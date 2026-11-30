<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('hotel_id')->nullable()->after('role')->constrained('hoteles')->nullOnDelete();
            $table->index(['role', 'hotel_id']);
        });

        DB::table('users')->where('role', 'admin')->update(['role' => 'master_admin']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'master_admin')->update(['role' => 'admin']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'hotel_id']);
            $table->dropConstrainedForeignId('hotel_id');
        });
    }
};

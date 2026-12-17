<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // A new user has not chosen a semester yet, so there should be no default of 3.
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('current_semester')->nullable()->default(null)->change();
        });

        // Accounts that never picked a major never picked a semester either.
        DB::table('users')->whereNull('major_id')->update(['current_semester' => null]);
    }

    public function down(): void
    {
        DB::table('users')->whereNull('current_semester')->update(['current_semester' => 3]);

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('current_semester')->default(3)->nullable(false)->change();
        });
    }
};

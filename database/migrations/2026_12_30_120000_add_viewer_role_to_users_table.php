<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'client', 'viewer') NOT NULL DEFAULT 'client'");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('client')->change();
        });
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'viewer')->update(['role' => 'client']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'client') NOT NULL DEFAULT 'client'");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'client'])->default('client')->change();
        });
    }
};

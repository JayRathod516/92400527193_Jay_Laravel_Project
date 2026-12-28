<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username', 50)->unique()->after('name');
            $t->enum('role', ['admin', 'user'])->default('user')->after('password');
        });
    }
    public function down(): void {
        Schema::table('users', fn (Blueprint $t) => $t->dropUnique(['username']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['username', 'role']));
    }
};

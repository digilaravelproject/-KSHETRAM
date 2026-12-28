<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->boolean('active')->default(true)->after('password');
            $table->boolean('is_super_admin')->default(false)->after('active');
            $table->json('permissions')->nullable()->after('is_super_admin');
        });

        // The first/original administrator owns the installation and must retain full access.
        Admin::query()->oldest('id')->limit(1)->update(['is_super_admin' => true]);
        DB::table('admins')
            ->where('is_super_admin', false)
            ->update(['permissions' => json_encode([])]);
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['active', 'is_super_admin', 'permissions']);
        });
    }
};

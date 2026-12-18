<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('graduation_events', function (Blueprint $table) {
            $table->string('admin_login_image')->nullable()->after('campus_image');
        });
    }

    public function down(): void
    {
        Schema::table('graduation_events', function (Blueprint $table) {
            $table->dropColumn('admin_login_image');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('graduation_events', 'campus_image')) {
            Schema::table('graduation_events', function (Blueprint $table): void {
                $table->string('campus_image')->nullable()->after('cover_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('graduation_events', 'campus_image')) {
            Schema::table('graduation_events', function (Blueprint $table): void {
                $table->dropColumn('campus_image');
            });
        }
    }
};

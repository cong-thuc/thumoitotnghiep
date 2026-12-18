<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('graduation_events', function (Blueprint $table) {
            $table->string('school_name', 180)->nullable()->after('major');
        });

        DB::table('graduation_events')
            ->whereNull('school_name')
            ->where(function ($query) {
                $query->where('venue', 'like', '%Đại học%')
                    ->orWhere('venue', 'like', '%Trường%');
            })
            ->update(['school_name' => DB::raw('venue')]);
    }

    public function down(): void
    {
        Schema::table('graduation_events', function (Blueprint $table) {
            $table->dropColumn('school_name');
        });
    }
};

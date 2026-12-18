<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('graduation_events', function (Blueprint $table) {
            $table->id();
            $table->string('graduate_name', 120)->default('Nguyễn Ngọc Bảo Tiên');
            $table->string('degree_title', 120)->default('Tân cử nhân');
            $table->string('major', 160)->nullable();
            $table->date('event_date');
            $table->string('event_time', 5)->default('08:30');
            $table->string('venue', 180);
            $table->string('address', 500);
            $table->text('greeting');
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('graduation_events'); }
};

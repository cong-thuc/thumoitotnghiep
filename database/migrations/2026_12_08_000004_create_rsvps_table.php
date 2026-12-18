<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name', 100);
            $table->string('phone', 30)->nullable()->index();
            $table->enum('attendance', ['yes', 'no', 'maybe'])->index();
            $table->unsignedTinyInteger('party_size')->default(0);
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('rsvps'); }
};

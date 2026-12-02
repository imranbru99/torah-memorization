<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasuk_packs', function (Blueprint $table) {
            $table->id();
            $table->string('pasuk_ref');
            $table->date('clean_on')->nullable();
            $table->string('teacher_name');
            $table->unsignedInteger('attempts')->default(0);
            $table->boolean('clean')->default(false);
            $table->string('parasha');
            $table->text('stumble')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasuk_packs');
    }
};

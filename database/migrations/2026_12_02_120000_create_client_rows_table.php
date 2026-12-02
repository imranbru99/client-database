<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_rows', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('city');
            $table->string('segment');
            $table->unsignedInteger('started_year')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_rows');
    }
};

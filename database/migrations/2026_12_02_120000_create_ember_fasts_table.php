<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ember_fasts', function (Blueprint $table) {
            $table->id();
            $table->string('fast_name');
            $table->date('kept_on')->nullable();
            $table->string('rule_name');
            $table->boolean('kept')->default(false);
            $table->string('broke_with');
            $table->unsignedInteger('hours')->default(0);
            $table->text('intention')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ember_fasts');
    }
};

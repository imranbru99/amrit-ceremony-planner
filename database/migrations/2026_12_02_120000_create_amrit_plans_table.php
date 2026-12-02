<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amrit_plans', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_name');
            $table->date('ceremony_on')->nullable();
            $table->string('gurdwara_name');
            $table->boolean('nitnem_ready')->default(false);
            $table->string('guide_name');
            $table->boolean('family_told')->default(false);
            $table->text('prep')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amrit_plans');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('standings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('league_id')->constrained()->cascadeOnDelete();
            $t->foreignId('team_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('played')->default(0);
            $t->unsignedInteger('won')->default(0);
            $t->unsignedInteger('drawn')->default(0);
            $t->unsignedInteger('lost')->default(0);
            $t->integer('goals_for')->default(0);
            $t->integer('goals_against')->default(0);
            $t->integer('points')->default(0);
            $t->string('form')->nullable(); // e.g. "fw fw fd fl fw"
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('standings'); }
};

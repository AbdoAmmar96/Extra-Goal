<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('fixtures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('league_id')->constrained()->cascadeOnDelete();
            $t->foreignId('home_team_id')->constrained('teams')->cascadeOnDelete();
            $t->foreignId('away_team_id')->constrained('teams')->cascadeOnDelete();
            $t->timestamp('kickoff_at')->nullable();
            $t->unsignedInteger('home_score')->nullable();
            $t->unsignedInteger('away_score')->nullable();
            $t->string('status')->default('upcoming'); // upcoming|live|finished
            $t->unsignedInteger('minute')->nullable();
            $t->string('day')->default('today');        // yesterday|today|tomorrow
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('fixtures'); }
};

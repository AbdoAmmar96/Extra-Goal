<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('scorers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('league_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('team')->nullable();
            $t->unsignedInteger('goals')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('scorers'); }
};

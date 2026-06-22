<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('teams', function (Blueprint $t) {
            $t->id();
            $t->foreignId('league_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('color')->default('#1f4fb5');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('teams'); }
};

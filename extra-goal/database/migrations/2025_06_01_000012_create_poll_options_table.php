<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('poll_options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('poll_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->unsignedBigInteger('votes')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('poll_options'); }
};

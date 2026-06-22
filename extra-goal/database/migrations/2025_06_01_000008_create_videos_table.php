<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('category')->default('goals'); // goals|docs|interviews
            $t->string('thumbnail')->nullable();
            $t->string('url')->nullable();
            $t->string('duration')->nullable();
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('videos'); }
};

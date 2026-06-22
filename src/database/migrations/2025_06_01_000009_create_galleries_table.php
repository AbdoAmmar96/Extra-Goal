<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('galleries', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('cover')->nullable();
            $t->json('images')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('galleries'); }
};

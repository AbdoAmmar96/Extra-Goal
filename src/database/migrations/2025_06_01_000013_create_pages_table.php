<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->longText('body')->nullable();
            $t->string('meta_description')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pages'); }
};

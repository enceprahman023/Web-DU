<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
             $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('content');
        $table->string('image'); // gambar utama
        $table->enum('status', ['draft', 'published'])->default('draft');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamp('published_at')->nullable();
        $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('news');
    }
};
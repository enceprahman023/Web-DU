<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page'); // 'home', 'pesantren', 'smpit', 'ma'
            $table->string('category'); // 'hero', 'dokumentasi', 'sejarah', 'sarana', 'ekskul', 'prestasi', 'guru', 'visi_misi', 'kepsek', 'program_image'
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('content')->nullable();
            $table->string('image')->nullable();
            $table->string('extra_1')->nullable(); // custom meta field (e.g. NIP / Email / link)
            $table->string('extra_2')->nullable(); // custom meta field
            $table->integer('order')->default(0);
            $table->string('status')->default('active'); // 'active', 'inactive'
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_contents');
    }
};

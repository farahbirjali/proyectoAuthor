<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('subject');
        $table->text('description');
        $table->string('publish_date');
        $table->string('status')->default('draft');
        $table->uuid('author_id');
        $table->integer('num_of_comments')->default(0);
        $table->timestamps();

        $table->foreign('author_id')
            ->references('id')
            ->on('authors')
            ->onDelete('cascade');
    });
}
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

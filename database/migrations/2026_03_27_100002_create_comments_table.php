<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('comments', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->text('description');
        $table->uuid('author_id');
        $table->uuid('post_id');
        $table->string('status')->default('draft');
        $table->string('comment_date');
        $table->timestamps();

        $table->foreign('author_id')
            ->references('id')
            ->on('authors')
            ->onDelete('cascade');

        $table->foreign('post_id')
            ->references('id')
            ->on('posts')
            ->onDelete('cascade');
    });
}
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};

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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('file_group_id')->nullable()->references('id')->on('file_groups')->restrictOnDelete();
            $table->string('name')->comment('Pretty file name');
            $table->string('path');
            $table->string('thumbnail_url')->nullable();
            $table->json('preview_content')->nullable()->comment('Array of preview content');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};

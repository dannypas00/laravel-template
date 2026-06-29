<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('file_access_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('price');
            $table->string('period');
            $table->timestamps();
        });

        // Add foreign key to files and file_groups tables
        Schema::table('files', function (Blueprint $table) {
            $table->foreignId('file_access_rule_id')
                ->after('id')
                ->nullable()
                ->references('id')
                ->on('file_access_rules')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('file_groups', function (Blueprint $table) {
            $table->foreignId('file_access_rule_id')
                ->after('id')
                ->nullable()
                ->references('id')
                ->on('file_access_rules')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_access_rules');
    }
};

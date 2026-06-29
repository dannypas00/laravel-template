<?php

declare(strict_types=1);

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
        Schema::table('files', function (Blueprint $table): void {
            $table->dropColumn('path');
            $table->dropColumn('original_file_name');
            $table->dropColumn('thumbnail_url');
            $table->dropColumn('preview_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};

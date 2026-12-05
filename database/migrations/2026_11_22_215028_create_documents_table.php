<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 Replace All
public function up(): void
{
    Schema::create('documents', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('uploaded_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->string('title');
        $table->string('document_number')->nullable();
        $table->date('document_date')->nullable();
        $table->unsignedSmallInteger('year');
        $table->text('description')->nullable();

        $table->string('file_path');
        $table->string('original_filename');
        $table->unsignedBigInteger('file_size')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('documents');
}

};

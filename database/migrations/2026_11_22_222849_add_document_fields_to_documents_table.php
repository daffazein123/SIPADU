
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->constrained('categories')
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
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['uploaded_by']);

            $table->dropColumn([
                'category_id',
                'uploaded_by',
                'title',
                'document_number',
                'document_date',
                'year',
                'description',
                'file_path',
                'original_filename',
                'file_size',
            ]);
        });
    }
};

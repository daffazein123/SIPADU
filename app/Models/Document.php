<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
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
    ];

    // Relasi ke tabel categories
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke tabel users
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Mendapatkan ekstensi file dalam huruf kecil dari nama file asli atau path.
     */
    public function fileExtension(): string
    {
        $source = $this->original_filename ?: $this->file_path;
        if (! is_string($source) || $source === '') {
            return '';
        }

        return strtolower((string) pathinfo($source, PATHINFO_EXTENSION));
    }

    /**
     * Memeriksa apakah dokumen berformat PDF.
     */
    public function isPdf(): bool
    {
        return $this->fileExtension() === 'pdf';
    }

    /**
     * Label ringkas jenis dokumen untuk tampilan UI.
     */
    public function fileTypeLabel(): string
    {
        return match ($this->fileExtension()) {
            'pdf' => 'PDF',
            'xls', 'xlsx' => 'Excel',
            'doc', 'docx' => 'Word',
            default => strtoupper($this->fileExtension() ?: 'Dokumen'),
        };
    }

    /**
     * Class ikon Bootstrap Icons sesuai jenis file dokumen.
     */
    public function fileIconClass(): string
    {
        return match ($this->fileExtension()) {
            'pdf' => 'bi-file-earmark-pdf-fill text-danger',
            'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
            'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
            default => 'bi-file-earmark-text text-secondary',
        };
    }

    /**
     * Class badge lembut sesuai jenis file dokumen.
     */
    public function fileBadgeClass(): string
    {
        return match ($this->fileExtension()) {
            'pdf' => 'sipadu-file-badge-pdf',
            'xls', 'xlsx' => 'sipadu-file-badge-excel',
            'doc', 'docx' => 'sipadu-file-badge-word',
            default => 'badge-sipadu-soft',
        };
    }

    /**
     * Ukuran file yang mudah dibaca (KB atau MB).
     */
    public function formattedFileSize(): string
    {
        if (! $this->file_size) {
            return '-';
        }

        return $this->file_size >= 1048576
            ? number_format($this->file_size / 1048576, 2) . ' MB'
            : number_format($this->file_size / 1024, 2) . ' KB';
    }
}

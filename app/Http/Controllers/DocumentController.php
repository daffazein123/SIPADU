<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use Closure;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Throwable;
use ZipArchive;

class DocumentController extends Controller
{
    /**
     * Ekstensi dokumen yang didukung beserta MIME dan penanda isi OOXML-nya.
     *
     * @var array<string, array{mimes: array<int, string>, ooxml_entry?: string}>
     */
    private const ALLOWED_FILE_TYPES = [
        'pdf' => [
            'mimes' => ['application/pdf'],
        ],
        'xls' => [
            'mimes' => [
                'application/vnd.ms-excel',
                'application/vnd.ms-office',
                'application/CDFV2',
                'application/x-ole-storage',
            ],
        ],
        'xlsx' => [
            'mimes' => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/zip',
            ],
            'ooxml_entry' => 'xl/workbook.xml',
        ],
        'doc' => [
            'mimes' => [
                'application/msword',
                'application/vnd.ms-office',
                'application/CDFV2',
                'application/x-ole-storage',
            ],
        ],
        'docx' => [
            'mimes' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip',
            ],
            'ooxml_entry' => 'word/document.xml',
        ],
    ];

    // Menampilkan daftar dokumen
    public function index(Request $request)
    {
        $query = Document::with('category')->latest();

        // Pencarian berdasarkan judul atau nomor dokumen
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter tahun
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        $documents = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('pages.documents.index', compact(
            'documents',
            'categories'
        ));
    }

    // Menampilkan form tambah dokumen
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('pages.documents.create', compact('categories'));
    }

    // Menyimpan dokumen
    public function store(Request $request)
    {
    $validated = $request->validate(
        $this->documentValidationRules(isRequired: true),
        $this->documentValidationMessages()
    );

    $file = $request->file('file');
    $filePath = $this->storeUploadedDocument($file);

    if (! $filePath) {
        return back()
            ->withInput()
            ->with('error', 'Gagal menyimpan file dokumen.');
    }

    try {
        DB::transaction(function () use ($validated, $file, $filePath) {
            $document = Document::create([
                'title' => $validated['title'],
                'category_id' => $validated['category_id'],
                'uploaded_by' => Auth::id(),
                'document_number' => $validated['document_number'] ?? null,
                'document_date' => $validated['document_date'],
                'year' => date('Y', strtotime($validated['document_date'])),
                'description' => $validated['description'] ?? null,
                'file_path' => $filePath,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
            ]);

            $this->logActivity(
                'CREATE',
                'Menambahkan dokumen: ' . $document->title,
                $document
            );
        });
    } catch (Throwable $exception) {
        Storage::disk('local')->delete($filePath);

        report($exception);

        return back()
            ->withInput()
            ->with('error', 'Gagal menyimpan data dokumen. Silakan coba kembali.');
    }

    return redirect()
        ->route('documents.index')
        ->with('success', 'Dokumen berhasil ditambahkan!');
}
    // Menampilkan detail dokumen
    public function show(string $id)
    {
        $document = Document::with('category', 'uploader')
            ->findOrFail($id);

        return view('pages.documents.show', compact('document'));
    }

    // Preview PDF (non-PDF dialihkan ke download aman)
    public function preview(string $id)
    {
        $document = Document::findOrFail($id);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        if (! $document->isPdf()) {
            return $this->download($id);
        }

        $path = Storage::disk('local')->path($document->file_path);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
        ]);
    }

    // Download dokumen
    public function download(string $id)
    {
        $document = Document::findOrFail($id);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        // Catat aktivitas pengunduhan dokumen
        $this->logActivity(
            'DOWNLOAD',
            'Mengunduh dokumen: ' . $document->title,
            $document
        );

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download(
            $document->file_path,
            $document->original_filename
        );
    }

    // Form edit dokumen
    public function edit(string $id)
    {
        $document = Document::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('pages.documents.edit', compact(
            'document',
            'categories'
        ));
    }

    // Memperbarui dokumen
    public function update(Request $request, string $id)
    {
    $document = Document::findOrFail($id);

    $validated = $request->validate(
        $this->documentValidationRules(isRequired: false),
        $this->documentValidationMessages()
    );

    $data = [
        'title' => $validated['title'],
        'category_id' => $validated['category_id'],
        'document_number' => $validated['document_number'] ?? null,
        'document_date' => $validated['document_date'],
        'year' => date('Y', strtotime($validated['document_date'])),
        'description' => $validated['description'] ?? null,
    ];

    $newFilePath = null;
    $oldFilePath = $document->file_path;

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $newFilePath = $this->storeUploadedDocument($file);

        if (! $newFilePath) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengunggah file dokumen baru.');
        }

        $data['file_path'] = $newFilePath;
        $data['original_filename'] = $file->getClientOriginalName();
        $data['file_size'] = $file->getSize();
    }

    try {
        DB::transaction(function () use ($document, $data) {
            $document->update($data);

            $this->logActivity(
                'UPDATE',
                'Memperbarui dokumen: ' . $document->title,
                $document
            );
        });
    } catch (Throwable $exception) {
        if ($newFilePath) {
            Storage::disk('local')->delete($newFilePath);
        }

        report($exception);

        return back()
            ->withInput()
            ->with('error', 'Gagal memperbarui dokumen. Silakan coba kembali.');
    }

    // Hapus file lama hanya setelah transaksi database berhasil.
    if ($newFilePath && $oldFilePath && $oldFilePath !== $newFilePath) {
        Storage::disk('local')->delete($oldFilePath);
    }

    return redirect()
        ->route('documents.index')
        ->with('success', 'Dokumen berhasil diperbarui!');
}
    // Menghapus dokumen
    public function destroy(string $id)
    {
    $document = Document::findOrFail($id);
    $filePath = $document->file_path;

    $disk = Storage::disk('local');
    $quarantinePath = null;

    // Pindahkan file ke karantina sebelum menghapus data database.
    if ($filePath && $disk->exists($filePath)) {
        $quarantinePath = 'deleted-documents/'
            . bin2hex(random_bytes(16))
            . '-'
            . basename($filePath);

        if (! $disk->move($filePath, $quarantinePath)) {
            return back()->with(
                'error',
                'File gagal dipindahkan. Dokumen tidak jadi dihapus.'
            );
        }
    }

    try {
        DB::transaction(function () use ($document) {
            $this->logActivity(
                'DELETE',
                'Menghapus dokumen: ' . $document->title,
                $document
            );

            $document->delete();
        });
    } catch (Throwable $exception) {
        // Jika database gagal, coba kembalikan file.
        if (
            $quarantinePath &&
            $disk->exists($quarantinePath)
        ) {
            if (! $disk->move($quarantinePath, $filePath)) {
                report(new \RuntimeException(
                    'Gagal mengembalikan file setelah transaksi penghapusan gagal: '
                    . $quarantinePath
                ));
            }
        }

        report($exception);

        return back()->with(
            'error',
            'Gagal menghapus data dokumen. Silakan coba kembali.'
        );
    }

    // Database berhasil. Hapus file dari karantina.
    if (
        $quarantinePath &&
        $disk->exists($quarantinePath) &&
        ! $disk->delete($quarantinePath)
    ) {
        report(new \RuntimeException(
            'File berada di karantina tetapi gagal dihapus: '
            . $quarantinePath
        ));
    }

    return redirect()
        ->route('documents.index')
        ->with('success', 'Dokumen berhasil dihapus!');
}

    /**
     * Aturan validasi dokumen untuk store dan update.
     *
     * @return array<string, mixed>
     */
    private function documentValidationRules(bool $isRequired): array
    {
        return [
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'document_number' => 'nullable|string|max:255',
            'document_date' => 'required|date',
            'description' => 'nullable|string',
            'file' => [
                $isRequired ? 'required' : 'nullable',
                'file',
                'max:10240',
                $this->strictDocumentFileRule(),
            ],
        ];
    }

    /**
     * Pesan validasi dokumen berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function documentValidationMessages(): array
    {
        return [
            'file.required' => 'File dokumen wajib dipilih.',
            'file.file' => 'File yang dipilih tidak valid.',
            'file.max' => 'Ukuran file dokumen maksimal 10 MB.',
        ];
    }

    /**
     * Validasi ketat ekstensi (lowercase) dan MIME aktual + struktur OOXML.
     * Mencegah file ZIP biasa atau file lain yang hanya diubah ekstensinya.
     */
    private function strictDocumentFileRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! $value instanceof UploadedFile) {
                $fail('File dokumen yang diunggah tidak valid.');
                return;
            }

            $extension = strtolower($value->getClientOriginalExtension());
            if (! array_key_exists($extension, self::ALLOWED_FILE_TYPES)) {
                $fail('Format file harus PDF (.pdf), Excel (.xls, .xlsx), atau Word (.doc, .docx).');
                return;
            }

            $rule = self::ALLOWED_FILE_TYPES[$extension];
            $detectedMime = (string) ($value->getMimeType() ?? '');

            if (! in_array($detectedMime, $rule['mimes'], true)) {
                $fail('Isi file tidak sesuai dengan format ' . strtoupper($extension) . ' yang dipilih.');
                return;
            }

            $realPath = $value->getRealPath();
            if ($realPath === false || ! is_file($realPath)) {
                $fail('File dokumen tidak dapat dibaca.');
                return;
            }

            if ($extension === 'pdf') {
                $header = file_get_contents($realPath, false, null, 0, 5);
                if ($header !== '%PDF-') {
                    $fail('Isi file harus berupa PDF yang valid.');
                }
                return;
            }

            if (isset($rule['ooxml_entry'])) {
                if (! $this->isValidOoxmlArchive($realPath, $rule['ooxml_entry'])) {
                    $fail('File bukan dokumen ' . strtoupper($extension) . ' yang valid (struktur arsip tidak sesuai).');
                }
            }
        };
    }

    /**
     * Memastikan file .xlsx / .docx benar-benar arsip OOXML yang valid, bukan ZIP sembarangan.
     */
    private function isValidOoxmlArchive(string $path, string $requiredEntry): bool
    {
        if (! class_exists(ZipArchive::class)) {
            return false;
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return false;
        }

        $hasContentTypes = $zip->locateName('[Content_Types].xml') !== false;
        $hasRequiredEntry = $zip->locateName($requiredEntry) !== false;
        $zip->close();

        return $hasContentTypes && $hasRequiredEntry;
    }

    /**
     * Menyimpan file dengan ekstensi lowercase ke disk public tanpa mengubah path folder.
     */
    private function storeUploadedDocument(UploadedFile $file): string|false
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = pathinfo($file->hashName(), PATHINFO_FILENAME) . '.' . $extension;

        return $file->storeAs('documents', $filename, 'local');
    }

    // Mencatat aktivitas pengguna
    private function logActivity(
        string $activity,
        string $description,
        ?Document $document = null
    ): void {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => $activity,
            'description' => $description,
            'subject_type' => $document ? Document::class : null,
            'subject_id' => $document?->id,
            'ip_address' => request()->ip(),
        ]);
    }
}

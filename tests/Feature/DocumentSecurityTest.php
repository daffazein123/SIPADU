<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->user = User::factory()->create();

        $this->category = Category::create([
            'name' => 'Laporan',
            'description' => 'Dokumen laporan pengujian',
        ]);
    }

    private function createDocument(): Document
    {
        $path = 'documents/test-document.pdf';

        Storage::disk('local')->put(
            $path,
            "%PDF-1.4\nDokumen pengujian SIPADU"
        );

        return Document::create([
            'category_id' => $this->category->id,
            'uploaded_by' => $this->user->id,
            'title' => 'Dokumen Pengujian',
            'document_number' => 'TEST/001',
            'document_date' => '2026-12-12',
            'year' => 2026,
            'description' => 'Dokumen untuk pengujian keamanan.',
            'file_path' => $path,
            'original_filename' => 'dokumen-pengujian.pdf',
            'file_size' => 100,
        ]);
    }

    public function test_guest_cannot_preview_document(): void
    {
        $document = $this->createDocument();

        $response = $this->get(
            route('documents.preview', $document->id)
        );

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_download_document(): void
    {
        $document = $this->createDocument();

        $response = $this->get(
            route('documents.download', $document->id)
        );

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_preview_document(): void
    {
        $document = $this->createDocument();

        $response = $this->actingAs($this->user)->get(
            route('documents.preview', $document->id)
        );

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_authenticated_user_can_download_document(): void
    {
        $document = $this->createDocument();

        $response = $this->actingAs($this->user)->get(
            route('documents.download', $document->id)
        );

        $response->assertDownload('dokumen-pengujian.pdf');
    }

    public function test_replacing_document_deletes_old_file(): void
    {
        $document = $this->createDocument();
        $oldPath = $document->file_path;

        $response = $this->actingAs($this->user)->put(
            route('documents.update', $document->id),
            [
                'title' => 'Dokumen Pengujian Baru',
                'category_id' => $this->category->id,
                'document_number' => 'TEST/002',
                'document_date' => '2026-12-12',
                'description' => 'File sudah diperbarui.',
                'file' => UploadedFile::fake()->createWithContent(
                    'dokumen-baru.pdf',
                    "%PDF-1.4\nDokumen PDF baru untuk pengujian."
                ),
            ]
        );

        $response->assertRedirect(route('documents.index'));

        $document->refresh();

        $this->assertNotEquals($oldPath, $document->file_path);

       $this->assertFalse(
    Storage::disk('local')->exists($oldPath)
);

$this->assertTrue(
    Storage::disk('local')->exists($document->file_path)
);
    }

    public function test_deleting_document_also_deletes_its_file(): void
    {
        $document = $this->createDocument();
        $path = $document->file_path;

        $response = $this->actingAs($this->user)->delete(
            route('documents.destroy', $document->id)
        );

        $response->assertRedirect(route('documents.index'));

        $this->assertDatabaseMissing('documents', [
            'id' => $document->id,
        ]);

      $this->assertFalse(
    Storage::disk('local')->exists($path)
);
    }
}
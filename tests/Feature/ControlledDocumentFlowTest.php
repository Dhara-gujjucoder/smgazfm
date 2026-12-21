<?php

namespace Tests\Feature;

use App\Models\ControlledDocument;
use App\Models\ControlledDocumentAuditEvent;
use App\Models\ControlledDocumentCategory;
use App\Models\ControlledDocumentRead;
use App\Models\ControlledDocumentSignature;
use App\Models\ControlledDocumentSignatureRequest;
use App\Models\ControlledDocumentViewEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ControlledDocumentFlowTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        URL::forceRootUrl('http://localhost');
        config(['app.url' => 'http://localhost']);

        $this->admin = User::query()
            ->where('status', 1)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'super_admin', 'manager']);
            })
            ->firstOrFail();

        if (! $this->admin->email_verified_at) {
            $this->admin->forceFill(['email_verified_at' => now()])->save();
        }

        $this->actingAs($this->admin);
        Storage::fake('public');
    }

    private function documentPath(string $name, mixed $params = []): string
    {
        return '/'.ltrim(route($name, $params, false), '/');
    }

    public function test_category_pages_and_validation(): void
    {
        $this->get($this->documentPath('admin.document.categories.index'))
            ->assertOk()
            ->assertViewIs('document-new.categories.index');

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['category_name']);

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => 'test',
            'default_review_cycle' => '99',
            'default_audience' => 'not-a-real-audience',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['default_review_cycle', 'default_audience']);
    }

    public function test_category_create_does_not_hit_document_update_route(): void
    {
        $name = 'Flow Cat '.uniqid();

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $name,
            'description' => 'Used by automated flow test',
            'default_review_cycle' => '12',
            'default_audience' => 'all_employees',
        ])->assertOk()
            ->assertJson([
                'success' => true,
                'msg' => 'Category created successfully',
            ]);

        $this->assertDatabaseHas('controlled_document_categories', [
            'name' => $name,
            'default_review_cycle' => 12,
            'default_audience' => 'all_employees',
        ]);

        $category = ControlledDocumentCategory::where('name', $name)->firstOrFail();
        $this->get($this->documentPath('admin.document.categories.index'))
            ->assertOk()
            ->assertSee($this->documentPath('admin.document.dashboard', ['category' => $category->id]), false);

        $this->get($this->documentPath('admin.document.dashboard', ['category' => $category->id]))
            ->assertOk()
            ->assertSee('value="'.$category->id.'"', false);
    }

    public function test_category_duplicate_edit_and_update(): void
    {
        $first = 'Flow Unique '.uniqid();
        $second = 'Flow Unique '.uniqid();

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $first,
        ])->assertOk();

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $second,
        ])->assertOk();

        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $first,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['category_name']);

        $category = ControlledDocumentCategory::where('name', $second)->firstOrFail();

        $this->getJson($this->documentPath('admin.document.categories.edit', $category->id))
            ->assertOk()
            ->assertJsonPath('data.name', $second);

        $updatedName = $second.' updated';

        $this->postJson($this->documentPath('admin.document.categories.update', $category->id), [
            'category_name' => $updatedName,
            'description' => 'Updated description',
            'default_owner_id' => $this->admin->id,
            'default_review_cycle' => '24',
            'default_audience' => 'all_contractors',
        ])->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('controlled_document_categories', [
            'id' => $category->id,
            'name' => $updatedName,
            'default_owner_id' => $this->admin->id,
            'default_review_cycle' => 24,
            'default_audience' => 'all_contractors',
        ]);
    }

    public function test_empty_category_can_be_deleted_and_category_with_documents_cannot(): void
    {
        $emptyName = 'Empty Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $emptyName,
        ])->assertOk();

        $empty = ControlledDocumentCategory::where('name', $emptyName)->firstOrFail();

        $this->postJson($this->documentPath('admin.document.categories.destroy', $empty->id))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('controlled_document_categories', ['id' => $empty->id]);

        $usedName = 'Used Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $usedName,
        ])->assertOk();

        $used = ControlledDocumentCategory::where('name', $usedName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->post($this->documentPath('admin.document.store'), [
            'title' => 'Doc In Cat '.uniqid(),
            'category_id' => $used->id,
            'owner_id' => $this->admin->id,
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk();

        $this->postJson($this->documentPath('admin.document.categories.destroy', $used->id))
            ->assertStatus(422)
            ->assertJsonPath('can_delete', false);

        $this->assertDatabaseHas('controlled_document_categories', [
            'id' => $used->id,
            'deleted_at' => null,
        ]);
    }

    public function test_document_create_requires_core_fields(): void
    {
        $this->get($this->documentPath('admin.document.create'))
            ->assertOk()
            ->assertViewIs('document-new.document-new-html')
            ->assertSee('Save as Draft', false)
            ->assertSee('Save &amp; Send for Review', false);

        $this->get($this->documentPath('admin.document.dashboard'))
            ->assertOk()
            ->assertSee('id="docFilterClassification"', false)
            ->assertSee('id="docSearch"', false)
            ->assertSee('id="docRepoTable"', false)
            ->assertDontSee('1,482', false)
            ->assertSee('Controlled documents', false);

        $this->get($this->documentPath('admin.document.categories.index'))
            ->assertOk()
            ->assertSee($this->documentPath('admin.document.create'), false);

        $this->get($this->documentPath('admin.document.workflow'))
            ->assertOk()
            ->assertViewIs('document-new.workflow.index')
            ->assertSee('Owner review', false)
            ->assertDontSee('DOC-OHS-118', false)
            ->assertDontSee('Mobile Equipment Inspection SOP', false)
            ->assertDontSee('MOC-0039-031', false);

        $this->postJson($this->documentPath('admin.document.store'), [
            'source' => 'upload',
        ])->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'category_id',
                'owner_id',
                'document_files',
                'classification',
                'audience',
                'owner_reviewer_id',
                'final_approver_id',
                'effective_date',
                'next_review_date',
            ]);
    }

    public function test_document_draft_publish_and_edit_flow(): void
    {
        $categoryName = 'Doc Flow Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Flow Document '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Draft description',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $this->assertSame('draft', $document->status);
        $this->assertSame(0, (int) $document->publish_status);
        $this->assertNotNull($document->current_version_id);
        $this->assertTrue($document->currentVersion->files->isNotEmpty());
        $this->assertSame('2026-08-26', optional($document->currentVersion->effective_date)->format('Y-m-d'));
        $this->assertSame('2027-08-26', optional($document->currentVersion->review_date)->format('Y-m-d'));

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('Add a message here to provide any important comments, instructions, or additional information related to the document.', false)
            ->assertSee('This message can be used when submitting the document for review or approval, requesting corrections or rework, or publishing the document as the final approved version.', false);

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertOk()
            ->assertViewIs('document-new.document-new-html')
            ->assertSee($title, false)
            ->assertDontSee('Update history', false);

        $this->post($this->documentPath('admin.document.update', $document->id), [
            'title' => $title.' published',
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Published description',
            'source' => 'upload',
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'publish',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document->refresh();
        $this->assertSame('active', $document->status);
        $this->assertSame(1, (int) $document->publish_status);
        $this->assertSame($title.' published', $document->title);
        $this->assertDatabaseHas('controlled_document_update_histories', [
            'document_id' => $document->id,
        ]);
        $this->assertDatabaseMissing('controlled_document_update_histories', [
            'document_id' => $document->id,
            'field' => 'description',
        ]);
        $this->assertSame(1, (int) $document->review_status);

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertRedirect($this->documentPath('admin.document.show', $document->id));

        $this->postJson($this->documentPath('admin.document.update', $document->id), [
            'title' => $title.' should not update',
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Blocked',
            'source' => 'upload',
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->get($this->documentPath('admin.document.show', $document->id))
            ->assertOk()
            ->assertViewIs('document-new.document-new-show')
            ->assertSee($title.' published', false)
            ->assertSee('All Employees', false)
            ->assertSee('Status History', false)
            ->assertSee('All Versions', false)
            ->assertSee('v1.0 Draft', false)
            ->assertSee('Published description', false)
            ->assertSee('Notes and status updates are closed', false)
            ->assertDontSee('Mark as reviewed', false)
            ->assertDontSee('Signature completion', false);

        $this->get($this->documentPath('admin.document.history', $document->id))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('title', $title.' published')
            ->assertJsonFragment(['field' => 'title'])
            ->assertJsonFragment(['field_label' => 'document title to "'.$title.' published"']);

        $this->getJson($this->documentPath('admin.document.versions', $document->id))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('document.locked', true)
            ->assertJsonPath('document.workflow_step', 4)
            ->assertJsonPath('document.classification', 'Company Document')
            ->assertJsonPath('document.can_create_version', true)
            ->assertJsonPath('document.classification_key', 'company_document')
            ->assertJsonPath('document.current_files.0.name', 'policy.pdf')
            ->assertJsonPath('document.edit_url', url($this->documentPath('admin.document.show_detail', $document->id)));

        $this->assertNotEmpty(
            $this->getJson($this->documentPath('admin.document.versions', $document->id))->json('document.current_files.0.url')
        );

        $this->postJson($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.1',
            'change_summary' => 'Corrected wording for the next cycle.',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['document_files']);

        $replacement = UploadedFile::fake()->createWithContent('next-cycle.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->post($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.1',
            'change_summary' => 'Corrected wording for the next cycle.',
            'document_files' => [$replacement],
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document->refresh();
        $this->assertSame('active', $document->status);
        $this->assertSame(1, (int) $document->publish_status);
        $this->assertSame('1.1', $document->currentVersion->version_number);
        $this->assertSame(2, $document->versions()->count());

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertRedirect($this->documentPath('admin.document.show', $document->id));

        $this->get($this->documentPath('admin.document.show', $document->id))
            ->assertOk()
            ->assertSee('Document Workflow', false)
            ->assertSee('All Employees', false)
            ->assertSee('Change summary', false)
            ->assertSee('Corrected wording for the next cycle.', false)
            ->assertDontSee('Signature completion', false);
    }

    public function test_draft_document_can_be_deleted_and_published_cannot(): void
    {
        $categoryName = 'Doc Delete Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Delete Draft '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Draft to delete',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk();

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $versionId = $document->current_version_id;
        $filePath = $document->currentVersion->file_path;

        $this->assertTrue($document->isDeletable());
        $this->assertTrue(Storage::disk('public')->exists($filePath));

        $this->getJson($this->documentPath('admin.document.versions', $document->id))
            ->assertOk()
            ->assertJsonPath('document.workflow_step', 1)
            ->assertJsonPath('document.title', $title)
            ->assertJsonPath('document.can_create_version', false);

        $blockedFile = UploadedFile::fake()->createWithContent('next.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->postJson($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.1',
            'document_files' => [$blockedFile],
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['version_number']);

        $this->getJson($this->documentPath('admin.document.dashboard'))
            ->assertOk()
            ->assertSee('js-doc-delete', false);

        $this->postJson($this->documentPath('admin.document.destroy', $document->id))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertNull(ControlledDocument::withTrashed()->find($document->id));
        $this->assertDatabaseMissing('controlled_document_versions', ['id' => $versionId]);
        $this->assertDatabaseMissing('controlled_document_version_files', ['document_version_id' => $versionId]);
        $this->assertDatabaseMissing('controlled_document_audience_rules', ['document_id' => $document->id]);
        $this->assertDatabaseMissing('controlled_document_workflow_approvals', ['document_version_id' => $versionId]);
        $this->assertFalse(Storage::disk('public')->exists($filePath));

        $publishedTitle = 'Published No Delete '.uniqid();
        $publishedFile = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->post($this->documentPath('admin.document.store'), [
            'title' => $publishedTitle,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'source' => 'upload',
            'document_files' => [$publishedFile],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'publish',
        ])->assertOk();

        $published = ControlledDocument::where('title', $publishedTitle)->firstOrFail();
        $this->assertFalse($published->isDeletable());

        $this->postJson($this->documentPath('admin.document.destroy', $published->id))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseHas('controlled_documents', ['id' => $published->id]);
    }

    public function test_document_cannot_be_deleted_after_read_or_sign(): void
    {
        $categoryName = 'Doc Read Sign Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Read Locked '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Lock after read',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk();

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $this->assertTrue($document->isDeletable());

        ControlledDocumentRead::remember($document->currentVersion, $this->admin->id, now());
        $document->refresh();
        $this->assertFalse($document->isDeletable());
        $this->assertTrue($document->hasBeenReadOrSigned());

        $this->postJson($this->documentPath('admin.document.destroy', $document->id))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseHas('controlled_documents', ['id' => $document->id]);

        $signTitle = 'Sign Locked '.uniqid();
        $signFile = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->post($this->documentPath('admin.document.store'), [
            'title' => $signTitle,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'source' => 'upload',
            'document_files' => [$signFile],
            'classification' => 'signature_required',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk();

        $signedDocument = ControlledDocument::where('title', $signTitle)->firstOrFail();
        $request = ControlledDocumentSignatureRequest::create([
            'document_id' => $signedDocument->id,
            'document_version_id' => $signedDocument->current_version_id,
            'user_id' => $this->admin->id,
            'status' => 'signed',
            'completed_at' => now(),
        ]);
        ControlledDocumentSignature::create([
            'signature_request_id' => $request->id,
            'document_version_id' => $signedDocument->current_version_id,
            'user_id' => $this->admin->id,
            'signed_at' => now(),
            'signature_method' => 'typed',
        ]);

        $signedDocument->refresh();
        $this->assertFalse($signedDocument->isDeletable());
        $this->postJson($this->documentPath('admin.document.destroy', $signedDocument->id))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
        $this->assertDatabaseHas('controlled_documents', ['id' => $signedDocument->id]);
    }

    public function test_new_version_accepts_replacement_uploads(): void
    {
        $categoryName = 'Doc Upload Ver '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $original = UploadedFile::fake()->createWithContent('original.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Upload Version '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Original file',
            'source' => 'upload',
            'document_files' => [$original],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'publish',
        ])->assertOk();

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $originalPath = $document->currentVersion->file_path;
        $replacement = UploadedFile::fake()->createWithContent('replacement.pdf', "%PDF-1.4\n2 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

        $this->post($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.1',
            'change_summary' => 'Replaced source file.',
            'require_resign' => 1,
            'document_files' => [$replacement],
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('redirect', url($this->documentPath('admin.document.dashboard')));

        $document->refresh();
        $this->assertSame('1.1', $document->currentVersion->version_number);
        $this->assertSame('replacement.pdf', $document->currentVersion->file_name);
        $this->assertNotSame($originalPath, $document->currentVersion->file_path);
        $this->assertTrue($document->isPublished());
        $this->assertTrue(Storage::disk('public')->exists($document->currentVersion->file_path));
        $this->assertDatabaseHas('controlled_document_version_files', [
            'document_version_id' => $document->current_version_id,
            'file_name' => 'replacement.pdf',
        ]);
        $this->assertDatabaseMissing('controlled_document_version_files', [
            'document_version_id' => $document->current_version_id,
            'file_name' => 'original.pdf',
        ]);
        $this->assertDatabaseHas('controlled_document_update_histories', [
            'document_id' => $document->id,
            'field' => 'version',
        ]);
        $this->get($this->documentPath('admin.document.history', $document->id))
            ->assertOk()
            ->assertJsonFragment(['field' => 'version'])
            ->assertJsonFragment(['field_label' => 'document version from "1.0" to "1.1"']);
    }

    public function test_signature_required_new_version_starts_review_and_blocks_another_until_published(): void
    {
        $categoryName = 'Sign Ver Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $original = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Sign Version '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Signature policy',
            'source' => 'upload',
            'document_files' => [$original],
            'classification' => 'signature_required',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'publish',
        ])->assertOk();

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $this->getJson($this->documentPath('admin.document.versions', $document->id))
            ->assertOk()
            ->assertJsonPath('document.can_create_version', true)
            ->assertJsonPath('document.classification_key', 'signature_required')
            ->assertJsonPath('document.current_files.0.name', 'policy.pdf');

        $replacement = UploadedFile::fake()->createWithContent('policy-v2.pdf', "%PDF-1.4\n2 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->post($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.1',
            'change_summary' => 'Updated for review.',
            'document_files' => [$replacement],
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document->refresh();
        $this->assertSame('1.1', $document->currentVersion->version_number);
        $this->assertSame('in_review', $document->currentVersion->status);
        $this->assertFalse($document->isPublished());
        $this->assertFalse($document->canCreateNewVersion());

        $another = UploadedFile::fake()->createWithContent('policy-v3.pdf', "%PDF-1.4\n3 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $this->postJson($this->documentPath('admin.document.versions.store', $document->id), [
            'version_number' => '1.2',
            'document_files' => [$another],
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['version_number']);
    }

    public function test_title_change_appears_in_update_history(): void
    {
        $categoryName = 'Doc Title Hist '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Title History '.uniqid();
        $updatedTitle = $title.' renamed';

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Same description',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'save_action' => 'draft',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document = ControlledDocument::where('title', $title)->firstOrFail();

        $this->post($this->documentPath('admin.document.update', $document->id), [
            'title' => $updatedTitle,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Revised purpose for the controlled document.',
            'source' => 'upload',
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'save_action' => 'draft',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('redirect', url($this->documentPath('admin.document.dashboard')));

        $this->get($this->documentPath('admin.document.history', $document->id))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('title', $updatedTitle)
            ->assertJsonPath('description', 'Revised purpose for the controlled document.')
            ->assertJsonFragment(['field' => 'title'])
            ->assertJsonFragment(['field_label' => 'document title to "'.$updatedTitle.'"'])
            ->assertJsonFragment(['card_title' => 'Updated document title to "'.$updatedTitle.'"'])
            ->assertJsonMissing(['field' => 'description']);

        $this->get($this->documentPath('admin.document.show', $document->id))
            ->assertOk()
            ->assertViewIs('document-new.document-new-show')
            ->assertSee('All Employees', false)
            ->assertSee('Status History', false)
            ->assertSee('All Versions', false)
            ->assertSee($updatedTitle, false)
            ->assertDontSee('Signature completion', false)
            ->assertSee('Mark as reviewed', false);
    }

    public function test_company_document_is_read_only_after_all_files_are_opened(): void
    {
        $learner = User::query()
            ->where('status', 1)
            ->whereIn('learner_type', [1, 2])
            ->whereHas('roles', function ($query) {
                $query->where('name', 'learner');
            })
            ->firstOrFail();

        if (! $learner->email_verified_at) {
            $learner->forceFill(['email_verified_at' => now()])->save();
        }

        $categoryName = 'Read Status Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $title = 'Read Status Doc '.uniqid();
        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Company document with multiple files',
            'source' => 'upload',
            'document_files' => [
                UploadedFile::fake()->createWithContent('one.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF"),
                UploadedFile::fake()->createWithContent('two.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF"),
            ],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-12-31',
            'next_review_date' => '2027-08-26',
            'save_action' => 'publish',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $files = $document->currentVersion->files;
        $this->assertGreaterThanOrEqual(2, $files->count());
        $firstFile = $files->get(0);
        $secondFile = $files->get(1);

        $memberStatus = function () use ($document, $learner) {
            $records = $this->get($this->documentPath('admin.document.show', $document->id))
                ->assertOk()
                ->viewData('signatoryRecords');

            return collect($records)->first(function ($row) use ($learner) {
                return $row['name'] === $learner->name
                    || ($learner->payroll_id && str_contains((string) $row['meta'], (string) $learner->payroll_id));
            });
        };

        $this->assertSame('Unread', $memberStatus()['status'] ?? null);

        ControlledDocumentViewEvent::recordFileAccess($firstFile, $learner, 'view');
        $this->assertSame('Unread', $memberStatus()['status'] ?? null);

        $this->actingAs($learner)
            ->get('/controlled-documents/files/'.$secondFile->id)
            ->assertOk();

        $this->actingAs($this->admin);
        $readRow = $memberStatus();
        $this->assertSame('Read', $readRow['status'] ?? null);
        $this->assertNotSame('—', $readRow['col_b'] ?? '—');
        $this->assertSame('2026-12-31', optional($document->currentVersion->due_date)->format('Y-m-d'));
        $this->assertDatabaseHas('controlled_document_reads', [
            'document_id' => $document->id,
            'document_version_id' => $document->current_version_id,
            'user_id' => $learner->id,
        ]);
        $this->assertNotNull(
            \App\Models\ControlledDocumentRead::query()
                ->where('document_version_id', $document->current_version_id)
                ->where('user_id', $learner->id)
                ->value('read_at')
        );
    }

    public function test_document_send_for_review_locks_edit_and_allows_rework(): void
    {
        $categoryName = 'Review Flow Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Review Flow '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Review flow',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'send_for_review',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document = ControlledDocument::where('title', $title)->firstOrFail();
        $this->assertSame('draft', $document->status);
        $this->assertSame(0, (int) $document->publish_status);
        $this->assertSame('in_review', $document->currentVersion->status);
        $this->assertTrue($document->isLockedForEdit());

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertRedirect($this->documentPath('admin.document.show', $document->id));

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('Document Workflow – Status &amp; Transitions', false)
            ->assertSee('Pending Review', false)
            ->assertSee('Request Rework', false)
            ->assertSee('Send for Approval', false)
            ->assertSee('Add a message here to provide any important comments, instructions, or additional information related to the document.', false)
            ->assertSee('This message can be used when submitting the document for review or approval, requesting corrections or rework, or publishing the document as the final approved version.', false)
            ->assertDontSee('Current status is Pending Review.', false)
            ->assertDontSee('add note and send for review', false)
            ->assertDontSee('Send for Review', false)
            ->assertDontSee('>Reject<', false);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_back',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_back',
            'comment' => 'Please correct the highlighted sections.',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('workflow.key', 'REVIEWER_REWORK')
            ->assertJsonPath('workflow.label', 'Reviewer Rework')
            ->assertJsonPath('comment.version_label', 'v1.0')
            ->assertJsonPath('comment.status_label', 'Reviewer Rework');

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('A message has been received from the reviewer or approver requesting that the document be rechecked.', false)
            ->assertSee('submit the document again for the next step in the approval process.', false);

        $document->refresh();
        $this->assertSame('review_rework', $document->currentVersion->status);
        $this->assertFalse($document->isLockedForEdit());

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertOk()
            ->assertViewIs('document-new.document-new-html');

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_to_review',
            'comment' => 'Updates completed. Please review again.',
        ])->assertOk()
            ->assertJsonPath('workflow.key', 'PENDING_REVIEW')
            ->assertJsonPath('workflow.label', 'Pending Review')
            ->assertJsonPath('comment.version_label', 'v1.0')
            ->assertJsonPath('comment.status_label', 'Pending Review');

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'reject',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_to_approval',
            'comment' => 'Review complete. Ready for approval.',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('workflow.key', 'PENDING_APPROVAL')
            ->assertJsonPath('workflow.label', 'Pending Approval')
            ->assertJsonPath('comment.version_label', 'v1.0')
            ->assertJsonPath('comment.status_label', 'Pending Approval')
            ->assertJsonPath('status_history.0.key', 'DRAFT')
            ->assertJsonPath('status_history.0.card_title', 'v1.0 Draft')
            ->assertJsonMissingPath('status_history.0.comment')
            ->assertJsonPath('status_history.1.key', 'PENDING_REVIEW')
            ->assertJsonPath('status_history.1.card_title', 'v1.0 Pending Review')
            ->assertJsonPath('status_history.2.key', 'REVIEWER_REWORK')
            ->assertJsonPath('status_history.3.key', 'PENDING_REVIEW')
            ->assertJsonPath('status_history.4.key', 'PENDING_APPROVAL')
            ->assertJsonPath('status_history.4.state', 'current');

        $document->refresh();
        $this->assertSame('approved', $document->currentVersion->status);
        $this->assertSame(1, (int) $document->review_status);
        $this->assertTrue($document->isLockedForEdit());

        $this->get($this->documentPath('admin.document.edit', $document->id))
            ->assertRedirect($this->documentPath('admin.document.show', $document->id));

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('Publish', false)
            ->assertSee('Request Rework', false)
            ->assertSee('Add a message here to provide any important comments, instructions, or additional information related to the document.', false)
            ->assertDontSee('>Reject<', false);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'publish',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_back',
            'comment' => 'Need a clearer audience description.',
        ])->assertOk()
            ->assertJsonPath('workflow.key', 'APPROVAL_REWORK')
            ->assertJsonPath('workflow.label', 'Approval Rework');

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('A message has been received from the reviewer or approver requesting that the document be rechecked.', false);

        $document->refresh();
        $this->assertFalse($document->isLockedForEdit());

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_to_approval',
            'comment' => 'Audience updated. Please approve.',
        ])->assertOk()
            ->assertJsonPath('workflow.key', 'PENDING_APPROVAL');

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'publish',
            'comment' => 'Approved for publication.',
        ])->assertOk()
            ->assertJsonPath('workflow.key', 'PUBLISHED')
            ->assertJsonPath('workflow.label', 'Published')
            ->assertJsonPath('status_history.7.key', 'PUBLISHED');

        $document->refresh();
        $this->assertSame('active', $document->status);
        $this->assertSame(1, (int) $document->publish_status);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'send_to_review',
            'comment' => 'Should not work.',
        ])->assertStatus(422);

        $this->postJson($this->documentPath('admin.document.comments.store', $document->id), [
            'workflow_action' => 'comment',
            'comment' => 'Note after publish should not work.',
        ])->assertStatus(422);

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('Published', false)
            ->assertSee('This document is published. Notes and status updates are closed.', false)
            ->assertDontSee('add note and send for review', false)
            ->assertDontSee('Current status is Draft.', false)
            ->assertDontSee('id="dvCommentForm"', false)
            ->assertDontSee('id="dvCommentArchive"', false)
            ->assertDontSee('>Archive<', false)
            ->assertSee('Document Workflow – Status &amp; Transitions', false);
    }

    public function test_workflow_notes_preview_loads_four_then_history_on_request(): void
    {
        $categoryName = 'Notes Preview Cat '.uniqid();
        $this->postJson($this->documentPath('admin.document.categories.store'), [
            'category_name' => $categoryName,
        ])->assertOk();

        $category = ControlledDocumentCategory::where('name', $categoryName)->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('policy.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
        $title = 'Notes Preview '.uniqid();

        $this->post($this->documentPath('admin.document.store'), [
            'title' => $title,
            'category_id' => $category->id,
            'owner_id' => $this->admin->id,
            'description' => 'Notes preview',
            'source' => 'upload',
            'document_files' => [$file],
            'classification' => 'company_document',
            'audience' => 'all_employees',
            'owner_reviewer_id' => $this->admin->id,
            'final_approver_id' => $this->admin->id,
            'effective_date' => '2026-08-26',
            'next_review_date' => '2027-08-26',
            'save_action' => 'draft',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $document = ControlledDocument::where('title', $title)->firstOrFail();

        foreach (range(1, 5) as $index) {
            ControlledDocumentAuditEvent::create([
                'document_id' => $document->id,
                'document_version_id' => $document->current_version_id,
                'event_type' => 'comment',
                'actor_type' => 'user',
                'actor_id' => $this->admin->id,
                'metadata_json' => [
                    'comment' => 'WF-NOTE-'.$index,
                    'status' => 'draft',
                    'action' => 'comment',
                    'version' => optional($document->currentVersion)->version_number,
                ],
                'created_at' => now()->addSeconds($index),
            ]);
        }

        $this->get($this->documentPath('admin.document.show_detail', $document->id))
            ->assertOk()
            ->assertSee('WF-NOTE-5', false)
            ->assertSee('WF-NOTE-2', false)
            ->assertDontSee('WF-NOTE-1', false)
            ->assertSee('View Workflow History', false);

        $oldestPreview = ControlledDocumentAuditEvent::query()
            ->where('document_id', $document->id)
            ->where('event_type', 'comment')
            ->orderByDesc('id')
            ->skip(3)
            ->firstOrFail();

        $this->getJson($this->documentPath('admin.document.comments.index', $document->id).'?before_id='.$oldestPreview->id)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('comments.0.text', 'WF-NOTE-1');
    }
}

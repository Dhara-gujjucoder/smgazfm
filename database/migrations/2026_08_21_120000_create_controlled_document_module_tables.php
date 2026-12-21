<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SOW-02 Document Control and Versioning.
 *
 * New module tables (prefixed controlled_*) so they do not collide with the
 * existing course-attachment `documents` table or the resource library.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('controlled_document_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->unsignedBigInteger('default_owner_id')->nullable();
            $table->unsignedSmallInteger('default_review_cycle')->nullable()->comment('Review cycle in months: 12, 24, 36');
            $table->string('default_audience', 50)->nullable()->comment('all_employees | all_salaried_employees | all_hourly_employees | all_contractors | all_admin_users');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'status'], 'idx_cdc_parent_status');
        });

        Schema::create('controlled_document_saved_audiences', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('controlled_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_code')->nullable()->unique()->comment('Controlled identifier e.g. SOP-001');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('classification', 40)->comment('signature_required | company_document');
            $table->string('status', 30)->default('draft')->comment('draft | active | archived');
            $table->unsignedBigInteger('current_version_id')->nullable()->comment('FK added after versions table');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('source_type', 30)->default('upload')->comment('create | upload | template');
            $table->unsignedBigInteger('template_document_id')->nullable();
            $table->boolean('allow_download')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('archived_by')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['classification', 'status'], 'idx_cd_class_status');
            $table->index(['category_id', 'owner_id'], 'idx_cd_category_owner');
            $table->index('title', 'idx_cd_title');
        });

        Schema::create('controlled_document_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->string('version_number', 50);
            $table->string('version_label')->nullable();
            $table->string('status', 30)->default('draft')->comment('draft | in_review | approved | current | superseded | archived | expired | voided');
            $table->string('classification', 40)->comment('snapshot of parent classification');
            $table->string('source_type', 30)->default('upload')->comment('create | upload | template');
            $table->longText('content_html')->nullable()->comment('In-app Copper Core editor content');
            $table->string('file_name')->nullable();
            $table->text('file_path')->nullable();
            $table->string('file_mime')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->longText('acknowledgement_statement')->nullable();
            $table->date('effective_date')->nullable();
            $table->date('review_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedBigInteger('owner_reviewer_id')->nullable();
            $table->unsignedBigInteger('final_approver_id')->nullable();
            $table->boolean('publish_immediately')->default(false);
            $table->boolean('create_signature_tasks')->default(false);
            $table->boolean('require_re_signature')->default(false);
            $table->boolean('allow_download')->default(true);
            $table->unsignedInteger('due_days_after_publish')->nullable();
            $table->date('due_date')->nullable();
            $table->boolean('hourly_signing_enabled')->default(false);
            $table->boolean('allow_account_esign')->default(true);
            $table->boolean('allow_employee_number_sign')->default(false);
            $table->boolean('allow_facilitator_sign')->default(false);
            $table->json('signature_methods')->nullable()->comment('typed_name, checkbox, drawn, signature_pad, facilitator_attestation');
            $table->unsignedInteger('audience_preview_count')->nullable();
            $table->text('change_summary')->nullable();
            $table->unsignedBigInteger('published_by')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('superseded_by')->nullable();
            $table->timestamp('superseded_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['document_id', 'version_number'], 'uniq_cdv_doc_version');
            $table->index(['document_id', 'status'], 'idx_cdv_doc_status');
            $table->index(['status', 'review_date'], 'idx_cdv_status_review');
            $table->index('effective_date', 'idx_cdv_effective');
        });

        Schema::create('controlled_document_saved_audience_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('saved_audience_id');
            $table->string('rule_type', 40)->comment('all_users | all_employees | employee_type | contractor_type | site | department | group | job_role | company | individual_user');
            $table->string('rule_value')->nullable()->comment('Target id or code; null for all_* rules');
            $table->string('match_mode', 20)->default('include')->comment('include | exclude');
            $table->boolean('required_flag')->default(true)->comment('true=signature obligation, false=visibility only');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['saved_audience_id', 'rule_type'], 'idx_cdsar_audience_type');
        });

        Schema::create('controlled_document_audience_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->unsignedBigInteger('saved_audience_id')->nullable();
            $table->string('rule_type', 40)->comment('all_users | all_employees | employee_type | contractor_type | site | department | group | job_role | company | individual_user');
            $table->string('rule_value')->nullable()->comment('Target id or code; null for all_* rules');
            $table->string('match_mode', 20)->default('include')->comment('include | exclude');
            $table->boolean('required_flag')->default(true)->comment('true=signature obligation, false=visibility only');
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['document_version_id', 'rule_type'], 'idx_cdar_version_type');
            $table->index(['document_id', 'rule_type'], 'idx_cdar_doc_type');
        });

        Schema::create('controlled_document_audience_snapshots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_version_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('employee_number', 100)->nullable();
            $table->json('matched_rules')->nullable()->comment('Which audience rules resolved this assignment');
            $table->boolean('signature_required')->default(false);
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->index(['document_version_id', 'signature_required'], 'idx_cdas_version_required');
            $table->index(['document_version_id', 'user_id'], 'idx_cdas_version_user');
            $table->index('employee_number', 'idx_cdas_employee_number');
        });

        Schema::create('controlled_document_workflow_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_version_id');
            $table->string('step', 40)->comment('owner_review | final_approval');
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->string('status', 30)->default('pending')->comment('pending | approved | rejected | skipped');
            $table->text('comments')->nullable();
            $table->unsignedBigInteger('acted_by')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['document_version_id', 'step', 'status'], 'idx_cdwa_version_step');
        });

        Schema::create('hourly_signature_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number', 100);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('facilitator_id')->nullable();
            $table->unsignedBigInteger('site_id')->nullable()->comment('training_rooms_management.id parent site');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('validation_method', 40)->nullable()->comment('last_name | dob | pin | badge | last_four | supervisor | site_department');
            $table->boolean('validation_passed')->default(false);
            $table->json('validation_metadata')->nullable();
            $table->string('status', 30)->default('in_progress')->comment('in_progress | completed | abandoned | failed_validation');
            $table->string('device_type', 40)->nullable()->comment('kiosk | tablet | desktop');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['employee_number', 'status'], 'idx_hss_emp_status');
            $table->index(['facilitator_id', 'started_at'], 'idx_hss_facilitator');
        });

        Schema::create('controlled_document_signature_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('employee_number', 100)->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 30)->default('pending')->comment('pending | signed | overdue | voided | waived | not_applicable | not_assigned');
            $table->string('source', 40)->default('publish')->comment('publish | re_signature | learning_path | moc | manual | hourly');
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamp('escalated_at')->nullable();
            $table->unsignedBigInteger('escalated_to')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['document_version_id', 'status'], 'idx_cdsr_version_status');
            $table->index(['user_id', 'status'], 'idx_cdsr_user_status');
            $table->index(['status', 'due_date'], 'idx_cdsr_status_due');
            $table->index('employee_number', 'idx_cdsr_employee_number');
        });

        Schema::create('controlled_document_signatures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('signature_request_id')->nullable();
            $table->unsignedBigInteger('document_version_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('employee_number', 100)->nullable();
            $table->unsignedBigInteger('hourly_session_id')->nullable();
            $table->timestamp('signed_at');
            $table->string('signature_method', 40)->comment('typed_name | checkbox | drawn | signature_pad | facilitator_attestation');
            $table->string('typed_name')->nullable();
            $table->boolean('acknowledgement_checked')->default(false);
            $table->text('signature_file')->nullable();
            $table->longText('signature_data')->nullable()->comment('Drawn signature payload');
            $table->unsignedBigInteger('facilitator_id')->nullable();
            $table->unsignedBigInteger('witness_id')->nullable();
            $table->string('witness_name')->nullable();
            $table->string('validation_method', 40)->nullable();
            $table->json('validation_metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('device_metadata')->nullable();
            $table->unsignedBigInteger('voided_by')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->text('void_reason')->nullable();
            $table->timestamps();

            $table->index(['document_version_id', 'signed_at'], 'idx_cds_version_signed');
            $table->index(['user_id', 'signed_at'], 'idx_cds_user_signed');
            $table->index('employee_number', 'idx_cds_employee_number');
            $table->index('hourly_session_id', 'idx_cds_hourly_session');
        });

        Schema::create('controlled_document_view_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_version_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('employee_number', 100)->nullable();
            $table->string('event_type', 20)->comment('view | download');
            $table->string('source', 40)->nullable()->comment('library | task | learning_path | hourly_kiosk | inspection | moc');
            $table->timestamp('occurred_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['document_version_id', 'event_type'], 'idx_cdve_version_type');
            $table->index(['user_id', 'occurred_at'], 'idx_cdve_user_time');
        });

        Schema::create('controlled_document_review_cycles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->date('review_due_date');
            $table->string('status', 30)->default('upcoming')->comment('upcoming | due | overdue | completed | cancelled');
            $table->timestamp('reminder_sent_at')->nullable();
            $table->unsignedBigInteger('completed_by')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_id', 'status', 'review_due_date'], 'idx_cdrc_owner_status');
            $table->index(['document_id', 'status'], 'idx_cdrc_doc_status');
        });

        Schema::create('controlled_document_audit_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id')->nullable();
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->string('event_type', 50)->comment('created | uploaded | edited | submitted_for_review | approved | rejected | published | archived | superseded | expired | audience_changed | signature_captured | signature_voided | re_signature_required | hourly_session | downloaded | viewed');
            $table->string('actor_type', 20)->default('user')->comment('user | facilitator | system');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('employee_number', 100)->nullable();
            $table->json('metadata_json')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['document_id', 'created_at'], 'idx_cdae_doc_time');
            $table->index(['document_version_id', 'event_type'], 'idx_cdae_version_type');
            $table->index(['actor_id', 'created_at'], 'idx_cdae_actor_time');
        });

        Schema::create('controlled_document_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id')->nullable();
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->unsignedBigInteger('signature_request_id')->nullable();
            $table->unsignedBigInteger('review_cycle_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('trigger', 50)->comment('new_signature_required | version_re_signature | review_due | overdue_escalation');
            $table->string('channel', 20)->default('email')->comment('email | in_app');
            $table->timestamp('sent_at')->nullable();
            $table->string('status', 20)->default('sent')->comment('queued | sent | failed');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['trigger', 'sent_at'], 'idx_cdnl_trigger_sent');
            $table->index(['user_id', 'trigger'], 'idx_cdnl_user_trigger');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controlled_document_notification_logs');
        Schema::dropIfExists('controlled_document_audit_events');
        Schema::dropIfExists('controlled_document_review_cycles');
        Schema::dropIfExists('controlled_document_view_events');
        Schema::dropIfExists('controlled_document_signatures');
        Schema::dropIfExists('controlled_document_signature_requests');
        Schema::dropIfExists('hourly_signature_sessions');
        Schema::dropIfExists('controlled_document_workflow_approvals');
        Schema::dropIfExists('controlled_document_audience_snapshots');
        Schema::dropIfExists('controlled_document_audience_rules');
        Schema::dropIfExists('controlled_document_saved_audience_rules');

        Schema::dropIfExists('controlled_document_versions');
        Schema::dropIfExists('controlled_documents');
        Schema::dropIfExists('controlled_document_saved_audiences');
        Schema::dropIfExists('controlled_document_categories');
    }
};

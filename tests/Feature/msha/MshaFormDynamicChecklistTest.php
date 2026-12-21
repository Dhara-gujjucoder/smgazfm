<?php

namespace Tests\Feature\msha;

use App\Models\ApprovedTrainingReceivedTask;
use App\Models\CheckedMSHACheckboxField;
use App\Models\MSHACheckboxField;
use App\Models\MSHAForms;
use App\Models\ScheduleTemplate;
use App\Models\ScheduleTemplateMshaChecklistField;
use App\Models\TrainingSchedule;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Exercises the dynamic MSHA checklist (per class template) and the
 * multiple-MSHA-form-per-schedule behaviour in MSHAFormsController.
 *
 * Uses DatabaseTransactions (not RefreshDatabase) against the real dev DB —
 * every row created here is rolled back automatically at the end of each
 * test, so this suite is safe to run against the live asarco_smartlearn DB.
 */
class MshaFormDynamicChecklistTest extends TestCase
{
    use DatabaseTransactions;

    private User $actor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        Storage::fake('public');

        // .env's APP_URL includes the XAMPP subdirectory path (.../public), which
        // Apache strips in real requests but PHPUnit's HTTP test client does not.
        // Route to a root-relative base URL instead so route() helpers resolve
        // to paths PHPUnit can actually dispatch (e.g. /learner/msha_form/store).
        config(['app.url' => 'http://localhost']);
        \Illuminate\Support\Facades\URL::forceRootUrl('http://localhost');

        $this->actor = User::role('admin')->first() ?? User::role('manager')->first();
        $this->assertNotNull($this->actor, 'Need at least one admin/manager user in the DB to run as.');
    }

    private function makeTemplate(): ScheduleTemplate
    {
        return ScheduleTemplate::create([
            'title' => 'Test Template ' . uniqid(),
            'slug' => 'test-template-' . uniqid(),
            'training_type_id' => TrainingType::query()->value('id'),
            'status' => 1,
            'created_by' => $this->actor->id,
        ]);
    }

    private function makeSchedule(ScheduleTemplate $template): TrainingSchedule
    {
        return TrainingSchedule::create([
            'title' => 'Test Schedule ' . uniqid(),
            'slug' => 'test-schedule-' . uniqid(),
            'template_id' => $template->id,
            'scheduled_capacity' => 30,
            'scheduled_on' => now()->addDay()->toDateString(),
            'scheduled_from' => '09:00:00',
            'scheduled_to' => '17:00:00',
            'status' => 1,
            'is_draft' => 0,
            'created_by' => $this->actor->id,
        ]);
    }

    private function makeCheckbox(int $field, string $title, array $extra = []): MSHACheckboxField
    {
        return MSHACheckboxField::create(array_merge([
            'field' => $field,
            'title' => $title,
            'status' => 1,
            'is_other' => 0,
            'is_prechecked' => 0,
            'is_template' => 0,
        ], $extra));
    }

    private function makeLearner(): User
    {
        return User::create([
            'payroll_id' => 'TST-' . uniqid(),
            'first_name' => 'Test',
            'last_name' => 'Learner ' . uniqid(),
            'name' => 'Test Learner ' . uniqid(),
            'email' => 'msha.test+' . uniqid() . '@example.com',
            'password' => bcrypt('Password@123'),
            'status' => 1,
            'learner_type' => 1,
            'created_by' => $this->actor->id,
        ]);
    }

    // -----------------------------------------------------------------
    // A. Dynamic checklist resolution (MSHACheckboxField::forScheduleTemplate)
    // -----------------------------------------------------------------

    public function test_template_with_configured_fields_only_returns_its_own_selection()
    {
        $template = $this->makeTemplate();
        $otherTemplate = $this->makeTemplate();

        $assigned = $this->makeCheckbox(1, 'Assigned Field ' . uniqid());
        $notAssigned = $this->makeCheckbox(1, 'Not Assigned Field ' . uniqid());
        $otherOther = $this->makeCheckbox(4, 'Other (Specify)', ['is_other' => 1]);

        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $template->id,
            'msha_checkbox_field_id' => $assigned->id,
        ]);

        $fields = MSHACheckboxField::forScheduleTemplate($template->id);
        $ids = $fields->pluck('id')->all();

        $this->assertContains($assigned->id, $ids, 'Assigned field should be present');
        $this->assertNotContains($notAssigned->id, $ids, 'Unassigned field must not leak in');
        $this->assertContains($otherOther->id, $ids, 'Locked "other" fields must always be present once template has any selection');
    }

    public function test_template_with_no_configured_fields_falls_back_to_global_defaults()
    {
        $template = $this->makeTemplate();
        $global = $this->makeCheckbox(2, 'Global Field ' . uniqid(), ['is_template' => 0]);
        $templateScoped = $this->makeCheckbox(2, 'Someone Elses Template Field ' . uniqid(), ['is_template' => 1]);

        $fields = MSHACheckboxField::forScheduleTemplate($template->id);
        $ids = $fields->pluck('id')->all();

        $this->assertContains($global->id, $ids, 'Global (is_template=0) fields are the fallback when nothing is configured');
        $this->assertNotContains($templateScoped->id, $ids, 'Fields scoped to another template must not appear');
    }

    public function test_no_template_id_also_falls_back_to_global_defaults()
    {
        $global = $this->makeCheckbox(3, 'Generic Field ' . uniqid());

        $fields = MSHACheckboxField::forScheduleTemplate(null);

        $this->assertContains($global->id, $fields->pluck('id')->all());
    }

    public function test_allowed_ids_helper_matches_for_schedule_template_output()
    {
        $template = $this->makeTemplate();
        $assigned = $this->makeCheckbox(1, 'Allowed Ids Field ' . uniqid());

        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $template->id,
            'msha_checkbox_field_id' => $assigned->id,
        ]);

        $allowed = MSHACheckboxField::allowedIdsForScheduleTemplate($template->id);

        $this->assertContains((string) $assigned->id, $allowed);
        $this->assertIsString($allowed[0]);
    }

    // -----------------------------------------------------------------
    // B. Controller: store() dynamic filtering + multiple forms
    // -----------------------------------------------------------------

    public function test_store_persists_only_checkbox_ids_allowed_for_the_schedules_template()
    {
        $templateA = $this->makeTemplate();
        $templateB = $this->makeTemplate();
        $schedule = $this->makeSchedule($templateA);
        $learner = $this->makeLearner();

        $allowedField = $this->makeCheckbox(1, 'Allowed ' . uniqid());
        $foreignField = $this->makeCheckbox(1, 'Belongs To Other Template ' . uniqid());

        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $templateA->id,
            'msha_checkbox_field_id' => $allowedField->id,
        ]);
        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $templateB->id,
            'msha_checkbox_field_id' => $foreignField->id,
        ]);

        $response = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$allowedField->id, $foreignField->id],
        ]);

        $response->assertOk();
        $formId = $response->json('msha_form_id');

        $this->assertDatabaseHas('checked_msha_form_checkbox_fields', [
            'msha_form_id' => $formId,
            'checkbox_id' => $allowedField->id,
        ]);
        $this->assertDatabaseMissing('checked_msha_form_checkbox_fields', [
            'msha_form_id' => $formId,
            'checkbox_id' => $foreignField->id,
        ]);
    }

    public function test_store_without_training_id_skips_template_filtering()
    {
        $template = $this->makeTemplate();
        $learner = $this->makeLearner();
        $unrelatedField = $this->makeCheckbox(1, 'Unrelated Field ' . uniqid());

        // Not attached to any template's pivot at all.
        $response = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'msha_checkbox_fields_1' => [$unrelatedField->id],
        ]);

        $response->assertOk();
        $formId = $response->json('msha_form_id');

        $this->assertDatabaseHas('checked_msha_form_checkbox_fields', [
            'msha_form_id' => $formId,
            'checkbox_id' => $unrelatedField->id,
        ]);
    }

    public function test_two_learners_on_same_schedule_each_get_their_own_msha_form()
    {
        $template = $this->makeTemplate();
        $schedule = $this->makeSchedule($template);
        $field = $this->makeCheckbox(1, 'Shared Field ' . uniqid());
        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $template->id,
            'msha_checkbox_field_id' => $field->id,
        ]);

        $learnerA = $this->makeLearner();
        $learnerB = $this->makeLearner();

        $respA = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learnerA->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$field->id],
        ]);
        $respB = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learnerB->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$field->id],
        ]);

        $respA->assertOk();
        $respB->assertOk();

        $formIdA = $respA->json('msha_form_id');
        $formIdB = $respB->json('msha_form_id');

        $this->assertNotEquals($formIdA, $formIdB, 'Each learner must get an independent MSHA form row');
        $this->assertDatabaseHas('msha_forms', ['id' => $formIdA, 'user_id' => $learnerA->id, 'training_id' => $schedule->id]);
        $this->assertDatabaseHas('msha_forms', ['id' => $formIdB, 'user_id' => $learnerB->id, 'training_id' => $schedule->id]);

        $this->assertEquals(1, CheckedMSHACheckboxField::where('msha_form_id', $formIdA)->count());
        $this->assertEquals(1, CheckedMSHACheckboxField::where('msha_form_id', $formIdB)->count());
    }

    public function test_editing_an_existing_form_replaces_its_checked_fields_not_appends()
    {
        $template = $this->makeTemplate();
        $schedule = $this->makeSchedule($template);
        $learner = $this->makeLearner();
        $fieldOne = $this->makeCheckbox(1, 'Field One ' . uniqid());
        $fieldTwo = $this->makeCheckbox(1, 'Field Two ' . uniqid());

        foreach ([$fieldOne, $fieldTwo] as $f) {
            ScheduleTemplateMshaChecklistField::create([
                'schedule_template_id' => $template->id,
                'msha_checkbox_field_id' => $f->id,
            ]);
        }

        $create = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$fieldOne->id],
        ]);
        $formId = $create->json('msha_form_id');
        $this->assertEquals(1, CheckedMSHACheckboxField::where('msha_form_id', $formId)->count());

        $edit = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'editing_msha_form_id' => $formId,
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$fieldTwo->id],
        ]);
        $edit->assertOk();
        $this->assertEquals($formId, $edit->json('msha_form_id'), 'Editing must update the same form, not create a new one');

        $rows = CheckedMSHACheckboxField::where('msha_form_id', $formId)->get();
        $this->assertCount(1, $rows, 'Old checked fields must be replaced, not accumulated');
        $this->assertEquals($fieldTwo->id, $rows->first()->checkbox_id);
    }

    public function test_other_specify_free_text_is_persisted()
    {
        $template = $this->makeTemplate();
        $schedule = $this->makeSchedule($template);
        $learner = $this->makeLearner();
        $otherField = $this->makeCheckbox(1, 'Other (Specify)', ['is_other' => 1]);
        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $template->id,
            'msha_checkbox_field_id' => $otherField->id,
        ]);

        $response = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$otherField->id],
            'other_text_1_' . $otherField->id => 'Custom free-text reason',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('checked_msha_form_checkbox_fields', [
            'msha_form_id' => $response->json('msha_form_id'),
            'checkbox_id' => $otherField->id,
            'other_text' => 'Custom free-text reason',
        ]);
    }

    public function test_new_task_subrows_only_created_when_new_task_checkbox_is_checked()
    {
        // newTaskFieldId() matches by title globally ("New Task", field=1) — it is a
        // singleton lookup by title, not something scoped to our test data. So we must
        // reuse whatever the app's real "New Task" field id is, rather than creating a
        // second field with the same title (which would just be shadowed by the real one).
        $newTaskId = MSHACheckboxField::newTaskFieldId();
        $this->assertNotNull($newTaskId, 'Expected an existing active "New Task" (field=1) checkbox row in the DB.');
        $newTaskField = MSHACheckboxField::findOrFail($newTaskId);

        $template = $this->makeTemplate();
        $schedule = $this->makeSchedule($template);
        $learner = $this->makeLearner();
        $unrelatedField = $this->makeCheckbox(1, 'Unrelated ' . uniqid());
        foreach ([$newTaskField, $unrelatedField] as $f) {
            ScheduleTemplateMshaChecklistField::create([
                'schedule_template_id' => $template->id,
                'msha_checkbox_field_id' => $f->id,
            ]);
        }

        // Case 1: task rows submitted WITHOUT ticking "New Task" -> must be ignored.
        $withoutTicking = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$unrelatedField->id],
            'task_title' => ['Some task'],
            'task_date' => [now()->toDateString()],
        ]);
        $withoutTicking->assertOk();
        $this->assertEquals(0, ApprovedTrainingReceivedTask::where('msha_form_id', $withoutTicking->json('msha_form_id'))->count());

        // Case 2: "New Task" ticked -> rows must be created.
        $withTicking = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$newTaskField->id],
            'task_title' => ['Some task'],
            'task_date' => [now()->toDateString()],
        ]);
        $withTicking->assertOk();
        $this->assertEquals(1, ApprovedTrainingReceivedTask::where('msha_form_id', $withTicking->json('msha_form_id'))->count());
    }

    public function test_destroy_removes_form_and_all_related_child_rows()
    {
        $template = $this->makeTemplate();
        $schedule = $this->makeSchedule($template);
        $learner = $this->makeLearner();
        $field = $this->makeCheckbox(1, 'Destroy Field ' . uniqid());
        ScheduleTemplateMshaChecklistField::create([
            'schedule_template_id' => $template->id,
            'msha_checkbox_field_id' => $field->id,
        ]);

        $create = $this->actingAs($this->actor)->post(route('msha_form.store'), [
            'learner_id' => $learner->id,
            'training_id' => $schedule->id,
            'msha_checkbox_fields_1' => [$field->id],
        ]);
        $formId = $create->json('msha_form_id');
        $this->assertDatabaseHas('msha_forms', ['id' => $formId]);
        $this->assertTrue(CheckedMSHACheckboxField::where('msha_form_id', $formId)->exists());

        $destroy = $this->actingAs($this->actor)->post(route('msha_form.destroy'), ['msha_form_id' => $formId]);
        $destroy->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseMissing('msha_forms', ['id' => $formId]);
        $this->assertFalse(CheckedMSHACheckboxField::where('msha_form_id', $formId)->exists());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\JobListing;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('employer.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_seekers_cannot_access_the_employer_portal(): void
    {
        $seeker = User::factory()->create();

        $this->actingAs($seeker)->get(route('employer.dashboard'))->assertForbidden();
        $this->actingAs($seeker)->get(route('employer.jobs.index'))->assertForbidden();
        $this->actingAs($seeker)->get(route('employer.jobs.create'))->assertForbidden();
    }

    public function test_the_dashboard_shows_employer_statistics_and_recent_applicants(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer, ['title' => 'مطور Laravel']);
        $draft = $this->listing($employer, ['title' => 'مسودة غير منشورة', 'status' => JobListing::STATUS_DRAFT, 'published_at' => null]);

        $applied = User::factory()->create(['name' => 'سارة المتقدمة']);
        $interviewed = User::factory()->create(['name' => 'عمر المقابل']);

        $this->application($applied, $listing, Application::STATUS_APPLIED);
        $this->application($interviewed, $listing, Application::STATUS_INTERVIEW);

        $otherEmployer = $this->employer();
        $otherListing = $this->listing($otherEmployer, ['title' => 'وظيفة صاحب عمل آخر']);
        $this->application(User::factory()->create(['name' => 'متقدم خارجي']), $otherListing);

        $this->actingAs($employer)
            ->get(route('employer.dashboard'))
            ->assertOk()
            ->assertSee('لوحة التحكم')
            ->assertSee('وظائف نشطة')
            ->assertSee('إجمالي الطلبات')
            ->assertSee('طلبات جديدة')
            ->assertSee('مقابلات')
            ->assertSee('أحدث المتقدمين')
            ->assertSee('سارة المتقدمة')
            ->assertSee('مطور Laravel')
            ->assertSee('وظائفك المفتوحة')
            ->assertDontSee('متقدم خارجي')
            ->assertDontSee('وظيفة صاحب عمل آخر')
            ->assertDontSee($draft->title);
    }

    public function test_the_dashboard_shows_empty_states(): void
    {
        $this->actingAs($this->employer())
            ->get(route('employer.dashboard'))
            ->assertOk()
            ->assertSee('لم يتقدم أحد على وظائفك بعد.')
            ->assertSee('لا توجد وظائف مفتوحة حالياً.');
    }

    public function test_the_jobs_index_only_lists_the_employers_own_listings(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer, ['title' => 'وظيفتي المنشورة']);
        $other = $this->listing($this->employer(), ['title' => 'وظيفة صاحب عمل آخر']);

        $this->application(User::factory()->create(), $listing, Application::STATUS_APPLIED);
        $this->application(User::factory()->create(), $listing, Application::STATUS_REVIEWED);

        $this->actingAs($employer)
            ->get(route('employer.jobs.index'))
            ->assertOk()
            ->assertSee('وظيفتي المنشورة')
            ->assertSee('1 جديد')
            ->assertSee('1 بانتظار المراجعة')
            ->assertSee('2 متقدم')
            ->assertDontSee($other->title);
    }

    public function test_the_jobs_index_can_be_filtered_by_status(): void
    {
        $employer = $this->employer();
        $draft = $this->listing($employer, ['title' => 'وظيفة كمسودة', 'status' => JobListing::STATUS_DRAFT, 'published_at' => null]);
        $open = $this->listing($employer, ['title' => 'وظيفة مفتوحة']);

        $this->actingAs($employer)
            ->get(route('employer.jobs.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee($draft->title)
            ->assertDontSee($open->title)
            ->assertSee('مسح الفلتر');
    }

    public function test_the_create_page_renders_the_job_form(): void
    {
        $category = Category::factory()->create(['name' => 'تقنية المعلومات']);
        $skill = Skill::factory()->create(['name' => 'Laravel']);

        $this->actingAs($this->employer())
            ->get(route('employer.jobs.create'))
            ->assertOk()
            ->assertSee('نشر وظيفة')
            ->assertSee('التفاصيل الأساسية')
            ->assertSee('المهارات')
            ->assertSee($category->name)
            ->assertSee($skill->name)
            ->assertSee('حفظ كمسودة')
            ->assertSee('نشر الوظيفة');
    }

    public function test_employers_can_save_a_job_listing_as_a_draft(): void
    {
        $employer = $this->employer();
        $category = Category::factory()->create();
        $selected = Skill::factory()->create();
        $requiredOnly = Skill::factory()->create();

        $response = $this->actingAs($employer)->post(route('employer.jobs.store'), $this->jobPayload([
            'category_id' => $category->id,
            'selected_skills' => [$selected->id, $requiredOnly->id],
            'required_skills' => [$requiredOnly->id],
            'intent' => 'save',
        ]));

        $listing = JobListing::query()->sole();

        $response
            ->assertRedirect(route('employer.jobs.edit', $listing))
            ->assertSessionHas('status', 'تم حفظ الوظيفة.');

        $this->assertSame(JobListing::STATUS_DRAFT, $listing->status);
        $this->assertSame($employer->id, $listing->posted_by);
        $this->assertNull($listing->published_at);

        $pivot = $listing->skills()->get()->keyBy('id');
        $this->assertFalse((bool) data_get($pivot->get($selected->id), 'pivot.is_required'));
        $this->assertTrue((bool) data_get($pivot->get($requiredOnly->id), 'pivot.is_required'));
    }

    public function test_employers_can_publish_a_job_listing_immediately(): void
    {
        $employer = $this->employer();

        $response = $this->actingAs($employer)->post(route('employer.jobs.store'), $this->jobPayload([
            'category_id' => Category::factory()->create()->id,
            'intent' => 'publish',
        ]));

        $listing = JobListing::query()->sole();

        $response->assertRedirect(route('employer.jobs.edit', $listing));

        $this->assertSame(JobListing::STATUS_OPEN, $listing->status);
        $this->assertNotNull($listing->published_at);
    }

    public function test_publishing_requires_the_essential_job_details(): void
    {
        $this->actingAs($this->employer())
            ->post(route('employer.jobs.store'), $this->jobPayload([
                'title' => '',
                'category_id' => Category::factory()->create()->id,
                'intent' => 'publish',
            ]))
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('job_listings', 0);
    }

    public function test_the_edit_page_shows_the_current_values_and_selected_skills(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer, ['title' => 'مهندس برمجيات']);
        $selected = Skill::factory()->create(['name' => 'PHP']);
        $required = Skill::factory()->create(['name' => 'Docker']);

        $listing->skills()->sync([
            $selected->id => ['is_required' => false],
            $required->id => ['is_required' => true],
        ]);

        $this->actingAs($employer)
            ->get(route('employer.jobs.edit', $listing))
            ->assertOk()
            ->assertSee('مهندس برمجيات')
            ->assertSee($selected->name)
            ->assertSee($required->name)
            ->assertSee('data-selects-skill="'.$selected->id.'"', false)
            ->assertSee('data-requires-skill="'.$required->id.'"', false)
            ->assertSee('حفظ التغييرات');
    }

    public function test_employers_can_update_their_job_listing(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer, ['title' => 'عنوان قديم']);

        $this->actingAs($employer)
            ->put(route('employer.jobs.update', $listing), $this->jobPayload([
                'title' => 'عنوان محدث',
                'category_id' => Category::factory()->create()->id,
                'intent' => 'save',
            ]))
            ->assertRedirect(route('employer.jobs.edit', $listing))
            ->assertSessionHas('status', 'تم حفظ الوظيفة.');

        $this->assertSame('عنوان محدث', $listing->fresh()->title);
    }

    public function test_employers_can_close_an_open_job_listing(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer);

        $this->actingAs($employer)
            ->patch(route('employer.jobs.close', $listing))
            ->assertRedirect()
            ->assertSessionHas('status', 'تم إغلاق الوظيفة.');

        $this->assertSame(JobListing::STATUS_CLOSED, $listing->fresh()->status);
    }

    public function test_other_employers_cannot_manage_someone_elses_listing(): void
    {
        $owner = $this->employer();
        $intruder = $this->employer();
        $listing = $this->listing($owner);

        $this->actingAs($intruder)->get(route('employer.jobs.edit', $listing))->assertForbidden();
        $this->actingAs($intruder)->get(route('employer.jobs.applicants', $listing))->assertForbidden();
        $this->actingAs($intruder)->patch(route('employer.jobs.close', $listing))->assertForbidden();
        $this->assertSame(JobListing::STATUS_OPEN, $listing->fresh()->status);
    }

    public function test_the_applicants_page_lists_applicants_with_actions(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer);
        $seeker = User::factory()->create(['name' => 'ليلى المتقدمة']);
        $application = $this->application($seeker, $listing, Application::STATUS_APPLIED, [
            'cover_letter' => 'أرغب بالانضمام إلى فريقكم.',
        ]);

        $this->actingAs($employer)
            ->get(route('employer.jobs.applicants', $listing))
            ->assertOk()
            ->assertSee('المتقدمون')
            ->assertSee('ليلى المتقدمة')
            ->assertSee('أرغب بالانضمام إلى فريقكم.')
            ->assertSee('قيد المراجعة')
            ->assertSee('مرفوض')
            ->assertSee(route('employer.applications.transition', $application), false);
    }

    public function test_employers_can_transition_an_application_status(): void
    {
        $employer = $this->employer();
        $listing = $this->listing($employer);
        $application = $this->application(User::factory()->create(), $listing, Application::STATUS_APPLIED);

        $this->actingAs($employer)
            ->patch(route('employer.applications.transition', $application), ['to' => Application::STATUS_REVIEWED])
            ->assertRedirect()
            ->assertSessionHas('status', 'تم تحديث حالة الطلب.');

        $this->assertSame(Application::STATUS_REVIEWED, $application->fresh()->status);
    }

    public function test_transitioning_someone_elses_application_is_forbidden(): void
    {
        $listing = $this->listing($this->employer());
        $application = $this->application(User::factory()->create(), $listing, Application::STATUS_APPLIED);

        $this->actingAs($this->employer())
            ->patch(route('employer.applications.transition', $application), ['to' => Application::STATUS_REVIEWED])
            ->assertForbidden();

        $this->assertSame(Application::STATUS_APPLIED, $application->fresh()->status);
    }

    private function employer(): User
    {
        return User::factory()->create(['role' => 'employer']);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function listing(User $employer, array $attributes = []): JobListing
    {
        return JobListing::factory()->create([
            'posted_by' => $employer->id,
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function application(
        User $seeker,
        JobListing $listing,
        string $status = Application::STATUS_APPLIED,
        array $attributes = [],
    ): Application {
        return Application::query()->create([
            'user_id' => $seeker->id,
            'job_listing_id' => $listing->id,
            'status' => $status,
            'applied_at' => now(),
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function jobPayload(array $overrides = []): array
    {
        return [
            'title' => 'مطور Laravel',
            'description' => 'نبحث عن مطور لبناء منتجاتنا.',
            'category_id' => Category::factory()->create()->id,
            'employment_type' => 'full_time',
            'workplace_type' => 'remote',
            'location' => 'دبي',
            'salary_min' => 5000,
            'salary_max' => 9000,
            'salary_currency' => 'USD',
            'expires_at' => now()->addMonth()->format('Y-m-d'),
            'intent' => 'save',
            ...$overrides,
        ];
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_employers_see_employer_navigation_in_the_app_shell(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'employer']))
            ->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('وظائفي')
            ->assertSee('نشر وظيفة')
            ->assertDontSee('طلباتي')
            ->assertDontSee('ملفي الشخصي');
    }

    public function test_seekers_see_seeker_navigation_only(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'seeker']))
            ->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('طلباتي')
            ->assertSee('ملفي الشخصي')
            ->assertDontSee('نشر وظيفة')
            ->assertDontSee('وظائفي');
    }
}

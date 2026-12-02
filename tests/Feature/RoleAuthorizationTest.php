<?php

namespace Tests\Feature;

use App\Models\AnalisisCpo;
use App\Models\User;
use App\Policies\LaboratoryAnalysisPolicy;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    public function test_viewer_can_read_analysis_routes_but_cannot_submit_data(): void
    {
        $viewer = (new User)->forceFill([
            'id' => 20,
            'role' => User::ROLE_VIEWER,
            'is_active' => true,
        ]);

        $this->actingAs($viewer)
            ->get('/analisis-cpo')
            ->assertRedirect(route('dashboard'));

        $this->actingAs($viewer)
            ->post('/analisis-cpo')
            ->assertForbidden();

        $this->actingAs($viewer)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_inactive_accounts_are_blocked_and_admin_it_has_read_only_dashboard_access(): void
    {
        $inactiveAnalyst = (new User)->forceFill([
            'id' => 21,
            'role' => User::ROLE_ANALIS_LAB,
            'is_active' => false,
        ]);

        $this->actingAs($inactiveAnalyst)->get('/dashboard')->assertForbidden();

        $admin = (new User)->forceFill([
            'id' => 22,
            'role' => User::ROLE_ADMIN_IT,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Manajemen Akun');

        $this->actingAs($admin)
            ->get('/')
            ->assertRedirect(route('dashboard'));

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee('Asisten QC (Quality Control)');

        $this->actingAs($admin)
            ->post('/analisis-cpo')
            ->assertForbidden();
    }

    public function test_assistant_cannot_create_new_transactions(): void
    {
        $assistant = (new User)->forceFill([
            'id' => 23,
            'role' => User::ROLE_ASISTEN_LAB,
            'is_active' => true,
        ]);

        $this->actingAs($assistant)
            ->post('/analisis-cpo')
            ->assertForbidden();
    }

    public function test_an_analyser_can_only_update_own_draft_records(): void
    {
        $policy = new LaboratoryAnalysisPolicy;
        $analyst = (new User)->forceFill(['id' => 30, 'role' => User::ROLE_ANALIS_LAB]);
        $ownDraft = (new AnalisisCpo)->forceFill(['created_by' => 30, 'status' => 'draft']);
        $otherDraft = (new AnalisisCpo)->forceFill(['created_by' => 31, 'status' => 'draft']);
        $ownApprovedRecord = (new AnalisisCpo)->forceFill(['created_by' => 30, 'status' => 'approved']);

        $this->assertTrue($policy->update($analyst, $ownDraft));
        $this->assertFalse($policy->update($analyst, $otherDraft));
        $this->assertFalse($policy->update($analyst, $ownApprovedRecord));
        $this->assertFalse($policy->delete($analyst, $ownDraft));
    }

    public function test_only_assistants_can_approve_draft_records(): void
    {
        $policy = new LaboratoryAnalysisPolicy;
        $assistant = (new User)->forceFill(['role' => User::ROLE_ASISTEN_LAB]);
        $analyst = (new User)->forceFill(['role' => User::ROLE_ANALIS_LAB]);
        $draft = (new AnalisisCpo)->forceFill(['status' => 'draft']);
        $approved = (new AnalisisCpo)->forceFill(['status' => 'approved']);

        $this->assertTrue($policy->approve($assistant, $draft));
        $this->assertFalse($policy->approve($analyst, $draft));
        $this->assertFalse($policy->approve($assistant, $approved));
    }

    public function test_admin_can_create_an_account_with_an_eight_character_password(): void
    {
        $admin = (new User)->forceFill([
            'id' => 40,
            'role' => User::ROLE_ADMIN_IT,
            'is_active' => true,
        ]);
        $email = 'password-test-'.uniqid().'@example.test';

        try {
            $this->actingAs($admin)
                ->from('/users')
                ->post('/users', [
                    'name' => 'Password Test',
                    'email' => $email,
                    'role' => User::ROLE_ANALIS_LAB,
                    'is_active' => '1',
                    'password' => 'short123',
                    'password_confirmation' => 'short123',
                ])
                ->assertRedirect('/users')
                ->assertSessionHasNoErrors();

            $user = User::where('email', $email)->firstOrFail();

            $this->assertTrue(Hash::check('short123', $user->password));
        } finally {
            User::where('email', $email)->delete();
        }
    }

    public function test_admin_cannot_create_an_account_with_a_password_shorter_than_eight_characters(): void
    {
        $admin = (new User)->forceFill([
            'id' => 41,
            'role' => User::ROLE_ADMIN_IT,
            'is_active' => true,
        ]);
        $email = 'short-password-test-'.uniqid().'@example.test';

        $this->actingAs($admin)
            ->from('/users')
            ->post('/users', [
                'name' => 'Short Password Test',
                'email' => $email,
                'role' => User::ROLE_ANALIS_LAB,
                'is_active' => '1',
                'password' => 'short77',
                'password_confirmation' => 'short77',
            ])
            ->assertRedirect('/users')
            ->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => $email]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FirstLoginPasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Dr. Test User',
            'email' => 'first.login@mawch-sokoto.org',
            'role' => 'doctor',
            'password' => 'password',
        ], $attributes));
    }

    public function test_new_accounts_must_change_password_by_default(): void
    {
        $this->assertTrue($this->makeUser()->fresh()->must_change_password);
    }

    public function test_first_login_redirects_to_change_password_and_blocks_portal(): void
    {
        $this->makeUser();

        $this->post('/login', [
            'email' => 'first.login@mawch-sokoto.org',
            'password' => 'password',
            'portal' => 'doctor',
        ])->assertRedirect(route('password.change'));

        $this->get(route('doctor.dashboard'))->assertRedirect(route('password.change'));
        $this->get(route('password.change'))->assertOk()->assertSee('Set a new password');
    }

    public function test_changing_password_clears_flag_and_unlocks_portal(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user);

        $this->put(route('password.change.update'), [
            'current_password' => 'password',
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
        ])->assertRedirect(route('doctor.dashboard'));

        $user->refresh();
        $this->assertFalse($user->must_change_password);
        $this->assertTrue(Hash::check('NewSecret123', $user->password));
    }

    public function test_password_change_validation(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user);

        // Wrong current password
        $this->put(route('password.change.update'), [
            'current_password' => 'wrong',
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
        ])->assertSessionHasErrors('current_password');

        // Reusing the same password
        $this->put(route('password.change.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_self_registered_patients_are_not_forced_to_change(): void
    {
        $this->post('/register', [
            'name' => 'Hauwa Musa',
            'email' => 'hauwa@example.com',
            'phone' => '+234 800 000 0999',
            'date_of_birth' => '1995-04-10',
            'gender' => 'Female',
            'blood_group' => 'O+',
            'password' => 'MyOwnPass123',
            'password_confirmation' => 'MyOwnPass123',
        ])->assertRedirect(route('patient.dashboard'));

        $this->assertFalse(User::where('email', 'hauwa@example.com')->first()->must_change_password);
        $this->get(route('patient.dashboard'))->assertOk();
    }
}

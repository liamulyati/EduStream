<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test landing page is accessible.
     */
    public function test_landing_page_is_accessible(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertViewIs('landing');
    }

    /**
     * Test login page is accessible.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test teacher can login successfully.
     */
    public function test_teacher_can_login_successfully(): void
    {
        // Create a teacher user
        $teacher = User::factory()->create([
            'email' => 'teacher@test.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'teacher@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('teacher.dashboard'));
        $this->assertAuthenticatedAs($teacher);
    }

    /**
     * Test student can login successfully.
     */
    public function test_student_can_login_successfully(): void
    {
        // Create a class first
        $class = ClassModel::factory()->create();

        // Create a student user
        $student = User::factory()->create([
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'class_id' => $class->id,
        ]);

        $response = $this->post(route('login'), [
            'email' => 'student@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    /**
     * Test login fails with invalid credentials.
     */
    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'nonexistent@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Test login fails with wrong password.
     */
    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('correctpassword'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'user@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Test login requires email.
     */
    public function test_login_requires_email(): void
    {
        $response = $this->post(route('login'), [
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Test login requires password.
     */
    public function test_login_requires_password(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'test@test.com',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    /**
     * Test login requires valid email format.
     */
    public function test_login_requires_valid_email_format(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Test authenticated user can logout.
     */
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('landing'));
        $this->assertGuest();
    }

    /**
     * Test logout invalidates session.
     */
    public function test_logout_invalidates_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        // Store something in session
        session(['test_key' => 'test_value']);

        $this->post(route('logout'));

        // Session should be invalidated
        $this->assertNull(session('test_key'));
        $this->assertGuest();
    }

    /**
     * Test session is regenerated after successful login.
     */
    public function test_session_is_regenerated_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
        ]);

        $oldSessionId = session()->getId();

        $this->post(route('login'), [
            'email' => 'test@test.com',
            'password' => 'password',
        ]);

        $newSessionId = session()->getId();

        $this->assertNotEquals($oldSessionId, $newSessionId);
    }

    /**
     * Test guest cannot access teacher dashboard.
     */
    public function test_guest_cannot_access_teacher_dashboard(): void
    {
        $response = $this->get(route('teacher.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test guest cannot access student dashboard.
     */
    public function test_guest_cannot_access_student_dashboard(): void
    {
        $response = $this->get(route('student.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test student cannot access teacher dashboard.
     */
    public function test_student_cannot_access_teacher_dashboard(): void
    {
        $class = ClassModel::factory()->create();
        $student = User::factory()->create([
            'role' => 'student',
            'class_id' => $class->id,
        ]);

        $this->actingAs($student);

        $response = $this->get(route('teacher.dashboard'));

        // Middleware redirects with 302, not 403
        $response->assertStatus(302);
    }

    /**
     * Test teacher cannot access student dashboard.
     */
    public function test_teacher_cannot_access_student_dashboard(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        $this->actingAs($teacher);

        $response = $this->get(route('student.dashboard'));

        // Middleware redirects with 302, not 403
        $response->assertStatus(302);
    }
}

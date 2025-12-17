<?php

namespace Tests\Unit;

use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerUnitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test showLanding returns correct view.
     */
    public function test_show_landing_returns_correct_view(): void
    {
        $controller = new AuthController();
        $response = $controller->showLanding();

        $this->assertEquals('landing', $response->name());
    }

    /**
     * Test showLogin returns correct view.
     */
    public function test_show_login_returns_correct_view(): void
    {
        $controller = new AuthController();
        $response = $controller->showLogin();

        $this->assertEquals('auth.login', $response->name());
    }

    /**
     * Test login method validates email field.
     */
    public function test_login_validates_email_field(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $request = Request::create('/login', 'POST', [
            'password' => 'password',
        ]);

        $controller = new AuthController();
        $controller->login($request);
    }

    /**
     * Test login method validates password field.
     */
    public function test_login_validates_password_field(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $request = Request::create('/login', 'POST', [
            'email' => 'test@test.com',
        ]);

        $controller = new AuthController();
        $controller->login($request);
    }

    /**
     * Test login method validates email format.
     */
    public function test_login_validates_email_format(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $request = Request::create('/login', 'POST', [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $controller = new AuthController();
        $controller->login($request);
    }

    /**
     * Test logout method logs out user.
     */
    public function test_logout_logs_out_user(): void
    {
        $user = User::factory()->create();
        Auth::login($user);

        $this->assertAuthenticated();

        $request = Request::create('/logout', 'POST');
        $request->setLaravelSession(session());

        $controller = new AuthController();
        $response = $controller->logout($request);

        $this->assertGuest();
        $this->assertEquals(route('landing'), $response->getTargetUrl());
    }

    /**
     * Test logout invalidates session.
     */
    public function test_logout_invalidates_session(): void
    {
        $user = User::factory()->create();
        Auth::login($user);

        $request = Request::create('/logout', 'POST');
        $request->setLaravelSession(session());

        session(['test_key' => 'test_value']);

        $controller = new AuthController();
        $controller->logout($request);

        $this->assertNull(session('test_key'));
    }

    /**
     * Test logout regenerates CSRF token.
     */
    public function test_logout_regenerates_csrf_token(): void
    {
        $user = User::factory()->create();
        Auth::login($user);

        $request = Request::create('/logout', 'POST');
        $request->setLaravelSession(session());

        $oldToken = session()->token();

        $controller = new AuthController();
        $controller->logout($request);

        $newToken = session()->token();

        $this->assertNotEquals($oldToken, $newToken);
    }

    /**
     * Test login redirects teacher to teacher dashboard.
     */
    public function test_login_redirects_teacher_to_teacher_dashboard(): void
    {
        $teacher = User::factory()->create([
            'email' => 'teacher@test.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        $request = Request::create('/login', 'POST', [
            'email' => 'teacher@test.com',
            'password' => 'password',
        ]);
        $request->setLaravelSession(session());

        $controller = new AuthController();
        $response = $controller->login($request);

        $this->assertEquals(route('teacher.dashboard'), $response->getTargetUrl());
    }

    /**
     * Test login redirects student to student dashboard.
     */
    public function test_login_redirects_student_to_student_dashboard(): void
    {
        $class = ClassModel::factory()->create();
        $student = User::factory()->create([
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'class_id' => $class->id,
        ]);

        $request = Request::create('/login', 'POST', [
            'email' => 'student@test.com',
            'password' => 'password',
        ]);
        $request->setLaravelSession(session());

        $controller = new AuthController();
        $response = $controller->login($request);

        $this->assertEquals(route('student.dashboard'), $response->getTargetUrl());
    }

    /**
     * Test login returns error with invalid credentials.
     */
    public function test_login_returns_error_with_invalid_credentials(): void
    {
        $request = Request::create('/login', 'POST', [
            'email' => 'nonexistent@test.com',
            'password' => 'wrongpassword',
        ]);
        $request->setLaravelSession(session());

        $controller = new AuthController();
        $response = $controller->login($request);

        $this->assertTrue($response->getSession()->has('errors'));
        $this->assertGuest();
    }
}

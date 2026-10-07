<?php

class AuthController extends Controller
{
    /**
     * Show the login page.
     */
    public function login(): void
    {
        if (Auth::check()) {
            redirectTo('dashboard');
        }

        $this->view('auth/login', [], false);
    }

    /**
     * Process login.
     */
    public function authenticate(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!isValidEmail($email) || $password === '') {
            Session::flash(
                'error',
                'Please enter a valid email and password.'
            );

            redirectTo('login');
        }

        if (Auth::attempt($email, $password)) {
            Session::flash(
                'success',
                'Login successful.'
            );

            redirectTo('dashboard');
        }

        Session::flash(
            'error',
            'Invalid email or password.'
        );

        redirectTo('login');
    }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        Auth::logout();
    }

    /**
     * Show registration page.
     */
    public function register(): void
    {
        if (Auth::check()) {
            redirectTo('dashboard');
        }

        $this->view('auth/register', [], false);
    }

    /**
     * Process user registration.
     */
    public function storeRegister(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['password_confirmation'] ?? '';
        $role = trim($_POST['role'] ?? 'TEAM_MEMBER');

        $_SESSION['old'] = [
            'name' => $name,
            'email' => $email,
            'role' => $role
        ];

        // Validations
        if (strlen($name) < 2) {
            Session::flash('error', 'Please enter your full name (minimum 2 characters).');
            redirectTo('register');
        }

        if (!isValidEmail($email)) {
            Session::flash('error', 'Please provide a valid email address.');
            redirectTo('register');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Password must be at least 6 characters in length.');
            redirectTo('register');
        }

        if ($password !== $confirmPassword) {
            Session::flash('error', 'Passwords do not match. Please re-enter.');
            redirectTo('register');
        }

        $allowedRoles = ['ADMIN', 'PROJECT_MANAGER', 'TEAM_MEMBER'];
        if (!in_array($role, $allowedRoles, true)) {
            $role = 'TEAM_MEMBER';
        }

        $userModel = new User();
        $existing = $userModel->findByEmail($email);
        if ($existing) {
            Session::flash('error', 'An account with this email address already exists.');
            redirectTo('register');
        }

        // Create the user
        $userId = $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'status' => 'ACTIVE'
        ]);

        unset($_SESSION['old']);

        if ($userId && Auth::attempt($email, $password)) {
            Session::flash('success', 'Your account has been registered successfully! Welcome aboard.');
            redirectTo('dashboard');
        }

        Session::flash('success', 'Registration successful! You may now sign in.');
        redirectTo('login');
    }

    /**
     * Show forgot-password page.
     */
    public function forgotPassword(): void
    {
        $this->view('auth/forgot-password', [], false);
    }
}
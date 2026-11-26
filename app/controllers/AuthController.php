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
        $mobileNumber = trim($_POST['mobile_number'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $dateOfJoining = trim($_POST['date_of_joining'] ?? '');
        $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
        $category = trim($_POST['category'] ?? 'STAFF');
        $department = trim($_POST['department'] ?? '');
        $studyYear = trim($_POST['study_year'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['password_confirmation'] ?? '';

        $_SESSION['old'] = [
            'name' => $name,
            'email' => $email,
            'mobile_number' => $mobileNumber,
            'gender' => $gender,
            'date_of_joining' => $dateOfJoining,
            'date_of_birth' => $dateOfBirth,
            'category' => $category,
            'department' => $department,
            'study_year' => $studyYear,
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

        if ($mobileNumber === '' || strlen(preg_replace('/\D+/', '', $mobileNumber)) < 7) {
            Session::flash('error', 'Please enter a valid mobile number.');
            redirectTo('register');
        }

        if (!in_array($gender, ['MALE', 'FEMALE', 'OTHER'], true)) {
            Session::flash('error', 'Please select your gender.');
            redirectTo('register');
        }

        if ($dateOfJoining === '' || $dateOfBirth === '') {
            Session::flash('error', 'Please provide both Date of Joining and Date of Birth.');
            redirectTo('register');
        }

        if (!in_array($category, ['STUDENT', 'STAFF'], true)) {
            Session::flash('error', 'Please select a valid category (Student or Staff).');
            redirectTo('register');
        }

        if ($category === 'STUDENT') {
            if ($department === '' || $studyYear === '') {
                Session::flash('error', 'Please enter your Department and Current Year of Study.');
                redirectTo('register');
            }
        } else {
            $department = null;
            $studyYear = null;
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Password must be at least 6 characters in length.');
            redirectTo('register');
        }

        if ($password !== $confirmPassword) {
            Session::flash('error', 'Passwords do not match. Please re-enter.');
            redirectTo('register');
        }

        // All public signups are automatically assigned TRAINEE by default
        $role = 'TRAINEE';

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
            'mobile_number' => $mobileNumber,
            'gender' => $gender,
            'date_of_joining' => $dateOfJoining,
            'date_of_birth' => $dateOfBirth,
            'category' => $category,
            'department' => $department,
            'study_year' => $studyYear,
            'password' => $password,
            'role' => $role,
            'status' => 'ACTIVE'
        ]);

        unset($_SESSION['old']);

        if ($userId && Auth::attempt($email, $password)) {
            Session::flash('success', 'Registration successful! You are assigned as Trainee pending Admin role review.');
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
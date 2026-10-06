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
     * Show forgot-password page.
     */
    public function forgotPassword(): void
    {
        $this->view('auth/forgot-password', [], false);
    }
}
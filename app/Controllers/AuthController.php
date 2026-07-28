<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Render Admin Login Page
     */
    public function login()
    {
        // If already logged in, redirect to admin dashboard
        if (session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/login', [
            'pageTitle' => 'Certify Me - Admin Login'
        ]);
    }

    /**
     * Process Admin Login POST Form
     */
    public function attemptLogin()
    {
        $usernameOrEmail = trim($this->request->getPost('username') ?? '');
        $password = $this->request->getPost('password') ?? '';

        if (empty($usernameOrEmail) || empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Please enter your username/email and password.');
        }

        $user = $this->userModel->authenticate($usernameOrEmail, $password);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
        }

        // Set session data
        session()->set([
            'is_admin_logged_in' => true,
            'user_id'            => $user['id'],
            'username'           => $user['username'],
            'email'              => $user['email'],
            'role'               => $user['role'] ?? 'admin'
        ]);

        return redirect()->to('/admin/dashboard')->with('success', "Welcome back, {$user['username']}!");
    }

    /**
     * Handle Admin Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out successfully.');
    }
}

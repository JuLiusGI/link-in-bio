<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

/**
 * Authentication Controller
 * 
 * Handles login/logout operations.
 */

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Attempt to log in a user
     */
    public function login(string $username, string $password): array
    {
        // Validate input
        $validator = new Validator(['username' => $username, 'password' => $password]);
        $validator->required('username')->required('password');

        if ($validator->fails()) {
            return [
                'success' => false,
                'error' => $validator->firstError()
            ];
        }

        // Verify credentials
        $user = $this->userModel->verifyPassword($username, $password);

        if (!$user) {
            return [
                'success' => false,
                'error' => 'Invalid username or password.'
            ];
        }

        // Set session
        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);

        return [
            'success' => true,
            'user' => $user
        ];
    }

    /**
     * Log out the current user
     */
    public function logout(): void
    {
        Session::destroy();
    }

    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return Session::isLoggedIn();
    }

    /**
     * Get current user ID
     */
    public function getCurrentUserId(): ?int
    {
        return Session::userId();
    }

    /**
     * Get current username
     */
    public function getCurrentUsername(): ?string
    {
        return Session::get('username');
    }

    /**
     * Require authentication (redirect if not logged in)
     */
    public function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            header('Location: login.php');
            exit;
        }
    }
}

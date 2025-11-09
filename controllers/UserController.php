<?php
// controllers/UserController.php

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    // Show registration form and handle POST
    public function register()
    {
        // Enable basic error reporting during development (optional)
        // Comment these out before production if you prefer.
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        $post = [
            'username' => '',
            'password' => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post['username'] = trim($_POST['username'] ?? '');
            $post['password'] = trim($_POST['password'] ?? '');

            // Simple validation
            if ($post['username'] === '') {
                $errors['username'] = 'Username is required.';
            }

            if ($post['password'] === '') {
                $errors['password'] = 'Password is required.';
            }

            // If no validation errors, try to insert the user
            if (empty($errors)) {
                try {
                    $userId = UserModel::createUser($post);

                    if ($userId) {
                        // Redirect to profile page for this new user
                        header('Location: profile.php?id=' . urlencode($userId));
                        exit;
                    } else {
                        $errors['db'] = 'There was a problem saving your account. Please try again later.';
                    }
                } catch (Exception $e) {
                    // Show helpful DB message while you're learning
                    $errors['db'] = 'Database error: ' . $e->getMessage();
                }
            }
        }

        // Always load the view (GET or POST with errors)
        require __DIR__ . '/../views/register.php';
    }

    // Show an individual user's profile
    public static function show()
    {
        // Enable errors while debugging
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        $errorMessage = null;
        $user = null;

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $errorMessage = 'No user ID specified.';
        } else {
            try {
                $user = UserModel::getUserById($id);
                if (!$user) {
                    $errorMessage = 'User not found.';
                }
            } catch (Exception $e) {
                $errorMessage = 'Database error: ' . $e->getMessage();
            }
        }

        require __DIR__ . '/../views/profile.php';
    }
}

<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/DeliveryAgent.php';

class AuthController
{
    public function login()
    {
        if (is_logged_in()) {
            redirect('dashboard');
        }

        $error = '';

        if (request_method() === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = User::findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Invalid email or password.';
            } elseif ($user['role'] !== 'agent') {
                $error = 'This login page is only for delivery agents.';
            } else {
                $agent = DeliveryAgent::findByUserId((int) $user['id']);

                if (!$user['is_active'] || !$agent || !$agent['is_approved']) {
                    $error = 'Your delivery agent account is still waiting for admin approval.';
                } else {
                    $_SESSION['user_id'] = (int) $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['agent_id'] = (int) $agent['id'];
                    redirect('dashboard');
                }
            }
        }

        render('auth/login', ['title' => 'Delivery Agent Login', 'error' => $error]);
    }

    public function register()
    {
        if (is_logged_in()) {
            redirect('dashboard');
        }

        $error = '';
        $success = '';

        if (request_method() === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $vehicleType = trim($_POST['vehicle_type'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || $email === '' || $phone === '' || $vehicleType === '' || $password === '') {
                $error = 'Please fill in all fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif (User::findByEmail($email)) {
                $error = 'This email is already registered.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $userId = User::createAgentUser($name, $email, $passwordHash, $phone);
                DeliveryAgent::create($userId, $vehicleType);
                $success = 'Registration submitted. Please wait for admin approval before logging in.';
            }
        }

        render('auth/register', [
            'title' => 'Delivery Agent Registration',
            'error' => $error,
            'success' => $success,
        ]);
    }

    public function logout()
    {
        session_destroy();
        redirect('login');
    }
}


<?php

require_once __DIR__ . '/../Models/DeliveryAgent.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/User.php';

class AgentController
{
    public function dashboard()
    {
        require_agent();
        $agent = $this->agent();
        $current = DeliveryAgent::currentAssignment((int) $agent['id']);

        render('agent/dashboard', [
            'title' => 'Delivery Dashboard',
            'agent' => $agent,
            'current' => $current,
            'availableCount' => DeliveryAgent::availableOrderCount(),
        ]);
    }

    public function profile()
    {
        require_agent();
        $agent = $this->agent();
        $error = '';
        $success = '';

        if (request_method() === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $vehicleType = trim($_POST['vehicle_type'] ?? '');
            $location = trim($_POST['current_location_text'] ?? '');

            if ($name === '' || $phone === '' || $vehicleType === '') {
                $error = 'Name, phone, and vehicle type are required.';
            } else {
                $profilePic = $this->uploadProfilePic();

                if ($profilePic === false) {
                    $error = 'Profile picture must be JPG, PNG, GIF, or WEBP and under 2 MB.';
                } else {
                    User::updateProfile((int) $_SESSION['user_id'], $name, $phone, $profilePic);
                    DeliveryAgent::updateProfile((int) $agent['id'], $vehicleType, $location);
                    $success = 'Profile updated successfully.';
                    $agent = $this->agent();
                }
            }
        }

        render('agent/profile', [
            'title' => 'My Profile',
            'agent' => $agent,
            'error' => $error,
            'success' => $success,
        ]);
    }

    public function available()
    {
        require_agent();
        render('agent/available', [
            'title' => 'Available Deliveries',
            'orders' => Order::availableOrders(),
            'agent' => $this->agent(),
        ]);
    }

    public function acceptDelivery()
    {
        require_agent();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $agentId = (int) $_SESSION['agent_id'];

        if (DeliveryAgent::currentAssignment($agentId)) {
            $_SESSION['flash_error'] = 'Please finish your current delivery before accepting another one.';
            redirect('available');
        }

        if (Order::accept($orderId, $agentId)) {
            redirect('current');
        }

        $_SESSION['flash_error'] = 'This delivery is no longer available.';
        redirect('available');
    }

    public function declineDelivery()
    {
        require_agent();
        $assignmentId = (int) ($_POST['assignment_id'] ?? 0);
        $agentId = (int) $_SESSION['agent_id'];

        Order::decline($assignmentId, $agentId);
        redirect('available');
    }

    public function current()
    {
        require_agent();
        $agentId = (int) $_SESSION['agent_id'];
        $current = DeliveryAgent::currentAssignment($agentId);
        $items = $current ? Order::itemsForOrder((int) $current['id']) : [];

        render('agent/current', [
            'title' => 'Current Delivery',
            'current' => $current,
            'items' => $items,
        ]);
    }

    public function history()
    {
        require_agent();
        render('agent/history', [
            'title' => 'Delivery History',
            'deliveries' => Order::deliveryHistory((int) $_SESSION['agent_id']),
        ]);
    }

    public function earnings()
    {
        require_agent();
        $agentId = (int) $_SESSION['agent_id'];

        render('agent/earnings', [
            'title' => 'Earnings',
            'today' => DeliveryAgent::deliveredEarnings($agentId, 'today'),
            'week' => DeliveryAgent::deliveredEarnings($agentId, 'week'),
            'month' => DeliveryAgent::deliveredEarnings($agentId, 'month'),
            'allTime' => DeliveryAgent::deliveredEarnings($agentId, 'all'),
        ]);
    }

    public function stats()
    {
        require_agent();
        render('agent/stats', [
            'title' => 'Performance Stats',
            'stats' => DeliveryAgent::performanceStats((int) $_SESSION['agent_id']),
        ]);
    }

    private function agent()
    {
        return DeliveryAgent::findByUserId((int) $_SESSION['user_id']);
    }

    private function uploadProfilePic()
    {
        if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK || $_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            return false;
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        $mime = mime_content_type($_FILES['profile_pic']['tmp_name']);
        if (!isset($allowed[$mime])) {
            return false;
        }

        $uploadDir = __DIR__ . '/../../uploads/profile_pics';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'agent_' . $_SESSION['user_id'] . '_' . time() . '.' . $allowed[$mime];
        $target = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
            return false;
        }

        return 'uploads/profile_pics/' . $fileName;
    }
}


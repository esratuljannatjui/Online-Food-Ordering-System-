<?php

require_once __DIR__ . '/../Models/DeliveryAgent.php';
require_once __DIR__ . '/../Models/Order.php';

class ApiController
{
    public function toggleOnline()
    {
        require_agent();
        $isOnline = (int) ($_POST['is_online'] ?? 0);
        $isOnline = $isOnline === 1 ? 1 : 0;

        DeliveryAgent::setOnline((int) $_SESSION['agent_id'], $isOnline);

        json_response([
            'success' => true,
            'is_online' => $isOnline,
            'message' => $isOnline ? 'You are online.' : 'You are offline.',
        ]);
    }

    public function checkAssignments()
    {
        require_agent();
        $agent = DeliveryAgent::findByUserId((int) $_SESSION['user_id']);
        $count = $agent && (int) $agent['is_online'] === 1 ? DeliveryAgent::availableOrderCount() : 0;

        json_response([
            'success' => true,
            'count' => $count,
            'message' => $count > 0 ? 'New delivery available.' : 'No new delivery right now.',
        ]);
    }

    public function updateDeliveryStatus()
    {
        require_agent();
        $assignmentId = (int) ($_POST['assignment_id'] ?? 0);
        $nextStatus = $_POST['next_status'] ?? '';

        if (!Order::updateDeliveryStatus($assignmentId, (int) $_SESSION['agent_id'], $nextStatus)) {
            json_response(['success' => false, 'message' => 'Status could not be updated.'], 400);
        }

        json_response([
            'success' => true,
            'status' => $nextStatus,
            'label' => ucwords(str_replace('_', ' ', $nextStatus)),
        ]);
    }

    public function customerOrderStatus()
    {
        $orderId = (int) ($_GET['order_id'] ?? 0);
        $status = Order::publicStatus($orderId);

        if (!$status) {
            json_response(['success' => false, 'message' => 'Order not found.'], 404);
        }

        json_response([
            'success' => true,
            'order_status' => $status['status'],
            'delivery_status' => $status['delivery_status'] ?? 'waiting_for_agent',
        ]);
    }
}


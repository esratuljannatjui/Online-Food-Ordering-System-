<?php

require_once __DIR__ . '/../../config/database.php';

class Order
{
    public static function availableOrders()
    {
        $stmt = db()->prepare(
            'SELECT o.*, r.name AS restaurant_name, r.address AS restaurant_address, r.city AS restaurant_city
             FROM orders o
             INNER JOIN restaurants r ON r.id = o.restaurant_id
             WHERE o.status = "ready" AND o.agent_id IS NULL
             ORDER BY o.created_at ASC'
        );
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function findAvailable($orderId)
    {
        $stmt = db()->prepare(
            'SELECT * FROM orders WHERE id = ? AND status = "ready" AND agent_id IS NULL LIMIT 1'
        );
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function accept($orderId, $agentId)
    {
        $connection = db();
        $connection->begin_transaction();

        $order = self::findAvailable($orderId);

        if (!$order) {
            $connection->rollback();
            return false;
        }

        $update = $connection->prepare('UPDATE orders SET agent_id = ? WHERE id = ? AND agent_id IS NULL');
        $update->bind_param('ii', $agentId, $orderId);
        $update->execute();

        if ($update->affected_rows !== 1) {
            $connection->rollback();
            return false;
        }

        $status = 'accepted';
        $insert = $connection->prepare(
            'INSERT INTO delivery_assignments (order_id, agent_id, assigned_at, status)
             VALUES (?, ?, NOW(), ?)'
        );
        $insert->bind_param('iis', $orderId, $agentId, $status);
        $insert->execute();

        $connection->commit();
        return true;
    }

    public static function decline($assignmentId, $agentId)
    {
        $connection = db();
        $connection->begin_transaction();

        $stmt = $connection->prepare(
            'SELECT order_id FROM delivery_assignments
             WHERE id = ? AND agent_id = ? AND status = "accepted"
             LIMIT 1'
        );
        $stmt->bind_param('ii', $assignmentId, $agentId);
        $stmt->execute();
        $assignment = $stmt->get_result()->fetch_assoc();

        if (!$assignment) {
            $connection->rollback();
            return false;
        }

        $declined = 'declined';
        $updateAssignment = $connection->prepare('UPDATE delivery_assignments SET status = ? WHERE id = ?');
        $updateAssignment->bind_param('si', $declined, $assignmentId);
        $updateAssignment->execute();

        $ready = 'ready';
        $orderId = (int) $assignment['order_id'];
        $updateOrder = $connection->prepare('UPDATE orders SET agent_id = NULL, status = ? WHERE id = ?');
        $updateOrder->bind_param('si', $ready, $orderId);
        $updateOrder->execute();

        $connection->commit();
        return true;
    }

    public static function updateDeliveryStatus($assignmentId, $agentId, $nextStatus)
    {
        $allowed = [
            'picked_up' => ['order_status' => 'picked_up', 'time_column' => 'picked_up_at'],
            'on_the_way' => ['order_status' => 'picked_up', 'time_column' => null],
            'delivered' => ['order_status' => 'delivered', 'time_column' => 'delivered_at'],
        ];

        if (!isset($allowed[$nextStatus])) {
            return false;
        }

        $connection = db();
        $connection->begin_transaction();

        $stmt = $connection->prepare(
            'SELECT order_id, status FROM delivery_assignments
             WHERE id = ? AND agent_id = ? AND status IN ("accepted", "picked_up", "on_the_way")
             LIMIT 1'
        );
        $stmt->bind_param('ii', $assignmentId, $agentId);
        $stmt->execute();
        $assignment = $stmt->get_result()->fetch_assoc();

        if (!$assignment || !self::isNextStatus($assignment['status'], $nextStatus)) {
            $connection->rollback();
            return false;
        }

        $timeColumn = $allowed[$nextStatus]['time_column'];
        if ($timeColumn) {
            $updateAssignment = $connection->prepare(
                "UPDATE delivery_assignments SET status = ?, {$timeColumn} = NOW() WHERE id = ?"
            );
        } else {
            $updateAssignment = $connection->prepare('UPDATE delivery_assignments SET status = ? WHERE id = ?');
        }
        $updateAssignment->bind_param('si', $nextStatus, $assignmentId);
        $updateAssignment->execute();

        $orderStatus = $allowed[$nextStatus]['order_status'];
        $orderId = (int) $assignment['order_id'];
        $updateOrder = $connection->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $updateOrder->bind_param('si', $orderStatus, $orderId);
        $updateOrder->execute();

        if ($nextStatus === 'delivered') {
            self::refreshAgentEarnings($agentId);
        }

        $connection->commit();
        return true;
    }

    public static function itemsForOrder($orderId)
    {
        $stmt = db()->prepare(
            'SELECT oi.quantity, oi.unit_price, mi.name
             FROM order_items oi
             INNER JOIN menu_items mi ON mi.id = oi.menu_item_id
             WHERE oi.order_id = ?
             ORDER BY mi.name'
        );
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function deliveryHistory($agentId)
    {
        $stmt = db()->prepare(
            'SELECT da.delivered_at, o.delivery_address, o.delivery_fee, r.name AS restaurant_name
             FROM delivery_assignments da
             INNER JOIN orders o ON o.id = da.order_id
             INNER JOIN restaurants r ON r.id = o.restaurant_id
             WHERE da.agent_id = ? AND da.status = "delivered"
             ORDER BY da.delivered_at DESC'
        );
        $stmt->bind_param('i', $agentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function publicStatus($orderId)
    {
        $stmt = db()->prepare(
            'SELECT o.status, da.status AS delivery_status
             FROM orders o
             LEFT JOIN delivery_assignments da ON da.order_id = o.id AND da.status != "declined"
             WHERE o.id = ?
             ORDER BY da.assigned_at DESC
             LIMIT 1'
        );
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    private static function isNextStatus($currentStatus, $nextStatus)
    {
        $flow = [
            'accepted' => 'picked_up',
            'picked_up' => 'on_the_way',
            'on_the_way' => 'delivered',
        ];

        return isset($flow[$currentStatus]) && $flow[$currentStatus] === $nextStatus;
    }

    private static function refreshAgentEarnings($agentId)
    {
        $stmt = db()->prepare(
            'UPDATE delivery_agents
             SET total_earnings = (
                 SELECT COALESCE(SUM(o.delivery_fee), 0)
                 FROM delivery_assignments da
                 INNER JOIN orders o ON o.id = da.order_id
                 WHERE da.agent_id = ? AND da.status = "delivered"
             )
             WHERE id = ?'
        );
        $stmt->bind_param('ii', $agentId, $agentId);
        $stmt->execute();
    }
}

<?php

require_once __DIR__ . '/../../config/database.php';

class DeliveryAgent
{
    public static function create($userId, $vehicleType)
    {
        $stmt = db()->prepare(
            'INSERT INTO delivery_agents (user_id, vehicle_type, is_online, current_location_text, total_earnings, is_approved)
             VALUES (?, ?, 0, "", 0, 0)'
        );
        $stmt->bind_param('is', $userId, $vehicleType);
        return $stmt->execute();
    }

    public static function findByUserId($userId)
    {
        $stmt = db()->prepare(
            'SELECT da.*, u.name, u.email, u.phone, u.profile_pic, u.is_active
             FROM delivery_agents da
             INNER JOIN users u ON u.id = da.user_id
             WHERE da.user_id = ?
             LIMIT 1'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function updateProfile($agentId, $vehicleType, $location)
    {
        $stmt = db()->prepare(
            'UPDATE delivery_agents SET vehicle_type = ?, current_location_text = ? WHERE id = ?'
        );
        $stmt->bind_param('ssi', $vehicleType, $location, $agentId);
        return $stmt->execute();
    }

    public static function setOnline($agentId, $isOnline)
    {
        $stmt = db()->prepare('UPDATE delivery_agents SET is_online = ? WHERE id = ?');
        $stmt->bind_param('ii', $isOnline, $agentId);
        return $stmt->execute();
    }

    public static function availableOrderCount()
    {
        $stmt = db()->prepare(
            'SELECT COUNT(*) AS total FROM orders WHERE status = "ready" AND agent_id IS NULL'
        );
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int) $row['total'];
    }

    public static function currentAssignment($agentId)
    {
        $stmt = db()->prepare(
            'SELECT da.status AS assignment_status, da.id AS assignment_id, da.assigned_at, da.picked_up_at,
                    da.delivered_at, o.*, r.name AS restaurant_name, r.address AS restaurant_address,
                    r.city AS restaurant_city, u.name AS customer_name
             FROM delivery_assignments da
             INNER JOIN orders o ON o.id = da.order_id
             INNER JOIN restaurants r ON r.id = o.restaurant_id
             INNER JOIN users u ON u.id = o.customer_id
             WHERE da.agent_id = ? AND da.status IN ("accepted", "picked_up", "on_the_way")
             ORDER BY da.assigned_at DESC
             LIMIT 1'
        );
        $stmt->bind_param('i', $agentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function deliveredEarnings($agentId, $period)
    {
        $sql = 'SELECT COALESCE(SUM(o.delivery_fee), 0) AS total
                FROM delivery_assignments da
                INNER JOIN orders o ON o.id = da.order_id
                WHERE da.agent_id = ? AND da.status = "delivered"';

        if ($period === 'today') {
            $sql .= ' AND DATE(da.delivered_at) = CURDATE()';
        } elseif ($period === 'week') {
            $sql .= ' AND YEARWEEK(da.delivered_at, 1) = YEARWEEK(CURDATE(), 1)';
        } elseif ($period === 'month') {
            $sql .= ' AND YEAR(da.delivered_at) = YEAR(CURDATE()) AND MONTH(da.delivered_at) = MONTH(CURDATE())';
        }

        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $agentId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (float) $row['total'];
    }

    public static function performanceStats($agentId)
    {
        $stmt = db()->prepare(
            'SELECT COUNT(*) AS completed,
                    COALESCE(AVG(TIMESTAMPDIFF(MINUTE, assigned_at, delivered_at)), 0) AS average_minutes
             FROM delivery_assignments
             WHERE agent_id = ? AND status = "delivered"'
        );
        $stmt->bind_param('i', $agentId);
        $stmt->execute();
        $stats = $stmt->get_result()->fetch_assoc();

        $complaintStmt = db()->prepare('SELECT COUNT(*) AS total FROM complaints WHERE agent_id = ?');
        $complaintStmt->bind_param('i', $agentId);
        $complaintStmt->execute();
        $complaints = $complaintStmt->get_result()->fetch_assoc();

        return [
            'completed' => (int) $stats['completed'],
            'average_minutes' => round((float) $stats['average_minutes']),
            'complaints' => (int) $complaints['total'],
        ];
    }
}


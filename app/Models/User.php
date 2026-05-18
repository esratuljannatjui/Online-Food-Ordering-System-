<?php

require_once __DIR__ . '/../../config/database.php';

class User
{
    public static function findByEmail($email)
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function findById($id)
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function createAgentUser($name, $email, $passwordHash, $phone)
    {
        $role = 'agent';
        $isActive = 0;
        $stmt = db()->prepare(
            'INSERT INTO users (name, email, password_hash, phone, role, is_active) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssssi', $name, $email, $passwordHash, $phone, $role, $isActive);
        $stmt->execute();
        return db()->insert_id;
    }

    public static function updateProfile($id, $name, $phone, $profilePic)
    {
        if ($profilePic) {
            $stmt = db()->prepare('UPDATE users SET name = ?, phone = ?, profile_pic = ? WHERE id = ?');
            $stmt->bind_param('sssi', $name, $phone, $profilePic, $id);
        } else {
            $stmt = db()->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
            $stmt->bind_param('ssi', $name, $phone, $id);
        }

        return $stmt->execute();
    }
}


<?php
// models/UserModel.php

require_once __DIR__ . '/../db_connect.php';

class UserModel
{
    protected static function getDB(): PDO
    {
        // $pdo is created in db_connect.php
        global $pdo;
        return $pdo;
    }

    // Insert a new user and return the new id
    public static function createUser(array $post)
    {
        $db = static::getDB();

        $sql = 'INSERT INTO users (username, password) VALUES (:username, :password)';
        $stmt = $db->prepare($sql);

        $success = $stmt->execute([
            ':username' => $post['username'],
            // Assignment says store password as plain text for now
            ':password' => $post['password'],
        ]);

        return $success ? $db->lastInsertId() : false;
    }

    // Fetch a single user by id
    public static function getUserById($id)
    {
        $db = static::getDB();
        $stmt = $db->prepare('SELECT id, username, password FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}

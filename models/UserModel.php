<?php

namespace models;

use core\Core;

class UserModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Core::getInstance()->db;
    }


    public function getUserById($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $this->db->query($sql, [':id' => $id]);

        if ($stmt) {
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        return false;
    }
}
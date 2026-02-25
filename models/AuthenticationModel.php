<?php

namespace models;

use core\Core;

class AuthenticationModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Core::getInstance()->db;
    }

    public function createUser($name, $email, $password, $role, $created_at, $avatar = '')
    {
        return $this->db->createUser($name, $email, $password, $role, $created_at, $avatar);
    }

    public function getUserByEmail($email)
    {
        return $this->db->getUserByEmail($email);
    }
}
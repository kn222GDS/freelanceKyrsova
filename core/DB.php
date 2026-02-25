<?php

namespace core;
use \PDO;
use PDOException;


class DB
{
    protected $pdo;

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function __construct($hostname, $login, $password, $database, $port)
    {
        $this->pdo = new PDO("mysql:host={$hostname};port={$port};dbname={$database}", $login, $password);
    }

    public function createUser($name, $email, $hashedPassword, $role, $created_at, $avatar)
    {
        $sql = "INSERT INTO users (name, email, password, role, created_at, avatar) 
            VALUES (?, ?, ?, ?, ?, ?)";

        try {
            $this->query($sql, [
                $name,
                $email,
                $hashedPassword,
                $role,
                $created_at,
                $avatar
            ]);

            return $this->query("SELECT LAST_INSERT_ID()")->fetchColumn();

        } catch (\Exception $e) {
            error_log("Помилка при створенні користувача: " . $e->getMessage());
            return false;
        }
    }

    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";

        try {
            $stmt = $this->query($sql, [$email]);

            return $stmt->fetch();
        } catch (\Exception $e) {
            error_log("Помилка при пошуку користувача: " . $e->getMessage());
            return false;
        }
    }

    public function addProject($clientId, $categoryId, $title, $description, $budget)
    {
        $sql = "INSERT INTO projects (client_id, category_id, title, description, budget, status) 
            VALUES (:client_id, :category_id, :title, :description, :budget, 'open')";

        $stmt = $this->pdo->prepare($sql);

        $result = $stmt->execute([
            ':client_id' => $clientId,
            ':category_id' => $categoryId,
            ':title' => $title,
            ':description' => $description,
            ':budget' => $budget
        ]);

        if (!$result) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'MySQL Error: ' . implode(" | ", $stmt->errorInfo()),
                'debug_data' => [
                    'client_id' => $clientId,
                    'category_id' => $categoryId,
                    'title' => $title,
                    'budget' => $budget
                ]
            ]);
            exit;
        }

        return $result;
    }
    public function getAllCategories()
    {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function getAllProjects()
    {
        $sql = "SELECT p.*, c.name as category_name, u.name as client_name 
                FROM projects p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN users u ON p.client_id = u.id
                WHERE p.status = 'open'
                ORDER BY p.created_at DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllFreelancers()
    {

        $sql = "SELECT id, name, avatar, created_at FROM users 
            WHERE role = 'freelancer' 
            ORDER BY created_at DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProjectById($id)
    {
        $sql = "SELECT p.*, c.name as category_name, c.icon as category_icon, u.name as client_name 
                FROM projects p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN users u ON p.client_id = u.id
                WHERE p.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function takeProject($projectId, $freelancerId)
    {

        $sql = "UPDATE projects 
                SET status = 'in_progress', freelancer_id = :freelancer_id 
                WHERE id = :id AND status = 'open'";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':freelancer_id' => $freelancerId,
            ':id' => $projectId
        ]);
    }

}


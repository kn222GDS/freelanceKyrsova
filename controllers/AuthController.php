<?php

namespace controllers;

use core\Controller;
use core\Core;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function registerAction()
    {
        if (\core\Core::getInstance()->requestMethod == "POST") {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'client';

            if (empty($name) && empty($email)) {
                $json = file_get_contents('php://input');
                $data = json_decode($json, true);

                $name = trim($data['name'] ?? '');
                $email = trim($data['email'] ?? '');
                $password = $data['password'] ?? '';
                $role = $data['role'] ?? 'client';
            }

            if (empty($name) || empty($email) || strlen($password) < 6) {
                echo json_encode(['status' => 'error', 'message' => 'Перевірте правильність заповнення полів (пароль від 6 симв.)']);
                die;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $created_at = date('Y-m-d H:i:s');

            $authModel = new \models\AuthenticationModel();
            $userId = $authModel->createUser($name, $email, $hashedPassword, $role, $created_at, '');

            if ($userId) {
                $_SESSION['user'] = [
                    'id' => $userId,
                    'name' => $name,
                    'role' => $role
                ];
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Цей Email вже зареєстровано!']);
            }

            die;
        }

        return $this->render('views/auth/register.php', [
            'title' => 'Створення аккаунту'
        ]);
    }

    public function authAction()
    {
        if (\core\Core::getInstance()->requestMethod == "POST") {

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email)) {
                $json = file_get_contents('php://input');
                $data = json_decode($json, true);
                $email = trim($data['email'] ?? '');
                $password = $data['password'] ?? '';
            }

            if (empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Введіть email та пароль']);
                die;
            }

            $authModel = new \models\AuthenticationModel();
            $user = $authModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'role' => $user['role']
                ];

                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Невірний email або пароль']);
            }
            die;
        }

        return $this->render('views/auth/auth.php', [
            'title' => 'Вхід до системи'
        ]);
    }

    public function logoutAction()
    {
        if (isset($_SESSION['user'])) {
            unset($_SESSION['user']);
        }

        session_destroy();

        header('Location: /');

        exit;
    }


    public function errorAction($code)
    {
        switch ($code){
            case 404: echo 'Error 404. Not Found';
                break;
        }
    }
    }
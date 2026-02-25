<?php

namespace controllers;

use core\Controller;

class CabinetController extends Controller
{
    public function indexAction()
    {
        if (!isset($_SESSION['user'])) {
            // Зверни увагу, у тебе тут /freelancer.php, залишаю як є
            header('Location: /freelancer.php?route=auth/auth');
            exit;
        }

        $user = $_SESSION['user'];

        $role = $user['role'] ?? 'freelancer';

        // Залежно від ролі завантажуємо різний шаблон
        if ($role === 'client') {

            $projectModel = new \models\ProjectModel();

            $myProjects = $projectModel->getProjectsByClientId($user['id']);

            return $this->render('views/cabinet/client.php', [
                'title' => 'Кабінет замовника — FreelanceHub',
                'user' => $user,
                'projects' => $myProjects
            ]);

        } else {
            $projectModel = new \models\ProjectModel();

            $myJobs = $projectModel->getProjectsByFreelancerId($user['id']);

            return $this->render('views/cabinet/freelancer.php', [
                'title' => 'Кабінет фрилансера — FreelanceHub',
                'user' => $user,
                'jobs' => $myJobs
            ]);
        }
    }
}
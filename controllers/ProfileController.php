<?php
namespace controllers;

use core\Controller;
use models\UserModel;
use models\ProjectModel;

class ProfileController extends Controller
{
    public function viewAction()
    {
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            die('Користувача не знайдено.');
        }

        $userModel = new UserModel();
        $freelancer = $userModel->getUserById($id);

        if (!$freelancer) {
            die('Користувача не знайдено.');
        }

        $clientProjects = [];
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client') {
            $projectModel = new ProjectModel();
            // Метод getOpenProjectsByClientId має бути у ProjectModel!
            $clientProjects = $projectModel->getOpenProjectsByClientId($_SESSION['user']['id']);
        }

        return $this->render('views/freelancer/view.php', [
            'title' => 'Профіль: ' . htmlspecialchars($freelancer['name']),
            'freelancer' => $freelancer,
            'clientProjects' => $clientProjects
        ]);
    }
}
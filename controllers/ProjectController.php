<?php

namespace controllers;

use core\Controller;
use models\ProjectModel;

class ProjectController extends Controller
{
    public function createAction()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
            header('Location: /index.php?route=cabinet/index');
            exit;
        }

        if (\core\Core::getInstance()->requestMethod === 'POST') {

            $title = trim($_POST['title'] ?? '');
            $categoryId = intval($_POST['category_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $budget = intval($_POST['budget'] ?? 0);
            $clientId = $_SESSION['user']['id'];

            if (!empty($title) && !empty($description) && $budget > 0 && $categoryId > 0) {

                $projectModel = new ProjectModel();
                $isSaved = $projectModel->addProject($clientId, $categoryId, $title, $description, $budget);

                if ($isSaved) {
                    echo json_encode(['status' => 'success']);
                    exit;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Не вдалося зберегти в базу.']);
                    exit;
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Заповніть всі обов\'язкові поля правильно.']);
                exit;
            }
        }

        return $this->render('views/project/create.php', [
            'title' => 'Створити проєкт — FreelanceHub'
        ]);
    }


    public function viewAction()
    {
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            die('Проєкт не знайдено або видалено.');
        }

        $projectModel = new ProjectModel();

        $project = $projectModel->getProjectById($id);

        if (!$project) {
            die('Проєкт не знайдено або видалено.');
        }

        $proposals = $projectModel->getProposalsByProjectId($id);

        return $this->render('views/project/view.php', [
            'title' => htmlspecialchars($project['title']) . ' — FreelanceHub',
            'project' => $project,
            'proposals' => $proposals
        ]);
    }


    public function takeAction()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'freelancer') {
            header('Location: /index.php?route=auth/auth');
            exit;
        }

        $projectId = intval($_GET['id'] ?? 0);
        $freelancerId = $_SESSION['user']['id'];

        $projectModel = new ProjectModel();

        if ($projectModel->takeProject($projectId, $freelancerId)) {
            header("Location: /index.php?route=project/view&id={$projectId}&success=1");
        } else {
            header("Location: /index.php?route=project/view&id={$projectId}&error=1");
        }
        exit;
    }

    public function submitProposalAction()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'freelancer') {
            header('Location: /index.php?route=auth/auth');
            exit;
        }

        if (\core\Core::getInstance()->requestMethod === 'POST') {

            $projectId = intval($_POST['project_id'] ?? 0);
            $price = intval($_POST['price'] ?? 0);
            $coverLetter = trim($_POST['cover_letter'] ?? '');
            $freelancerId = $_SESSION['user']['id'];

            if ($projectId > 0 && $price > 0 && !empty($coverLetter)) {

                $projectModel = new \models\ProjectModel();

                if ($projectModel->addProposal($projectId, $freelancerId, $coverLetter, $price)) {
                    // Успіх! Повертаємо на сторінку проєкту
                    header("Location: /index.php?route=project/view&id={$projectId}&success=1");
                    exit;
                }
            }
        }

        $fallbackId = intval($_POST['project_id'] ?? 0);
        header("Location: /index.php?route=project/view&id={$fallbackId}&error=1");
        exit;
    }

    public function acceptProposalAction()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
            header('Location: /index.php?route=auth/auth');
            exit;
        }

        $projectId = $_GET['project_id'] ?? null;
        $freelancerId = $_GET['freelancer_id'] ?? null;

        if ($projectId && $freelancerId) {
            $projectModel = new \models\ProjectModel();
            $projectModel->assignFreelancer($projectId, $freelancerId);
        }

        header('Location: /index.php?route=cabinet/index');
        exit;
    }

    public function completeAction()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'freelancer') {
            header('Location: /index.php?route=auth/auth');
            exit;
        }

        $projectId = intval($_GET['id'] ?? 0);
        $freelancerId = $_SESSION['user']['id'];

        if ($projectId > 0) {
            $projectModel = new \models\ProjectModel();

            $projectModel->completeProject($projectId, $freelancerId);
        }

        header("Location: /index.php?route=project/view&id={$projectId}");
        exit;
    }

    public function offerDirectlyAction()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client') {

            $projectId = intval($_POST['project_id'] ?? 0);
            $freelancerId = intval($_POST['freelancer_id'] ?? 0);
            $message = $_POST['message'] ?? '';

            if ($projectId > 0 && $freelancerId > 0) {
                $projectModel = new \models\ProjectModel();
                $projectModel->assignFreelancer($projectId, $freelancerId);
            }

            header("Location: /index.php?route=profile/view&id=" . $freelancerId);
            exit;
        }

        header("Location: /index.php");
        exit;
    }
}
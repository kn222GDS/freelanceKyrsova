<?php

namespace controllers;

use core\Controller;
use core\Core;

class FindJobController extends Controller
{
    public function indexAction()
    {
        $db = Core::getInstance()->db;

        if(Core::getInstance()->requestMethod == "POST"){
            $projects = $db->getAllProjects();
            echo json_encode($projects);
            die;
        }

        $db = \core\Core::getInstance()->db;
        $projects = $db->getAllProjects();
        $categories = $db->getAllCategories();

        $vars = [
            'title' => 'Пошук роботи | FreelanceHub',
            'projects' => $projects,
            'categories' => $categories
        ];

        return $this->render('views/findJob/index.php', $vars);
    }
}
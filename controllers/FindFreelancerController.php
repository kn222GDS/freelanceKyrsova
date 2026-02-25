<?php

namespace controllers;

use core\Controller;
use core\Core;

class FindFreelancerController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function indexAction()
    {
        $db = Core::getInstance()->db;
        $freelancers = $db->getAllFreelancers();

        $vars = [
            'title' => 'Наші фахівці | FreelanceHub',
            'freelancers' => $freelancers
        ];

        return $this->render('views/findFreelancer/index.php', $vars);
    }


    public function errorAction($code)
    {
        switch ($code){
            case 404: echo 'Error 404. Not Found';
                break;
        }
    }
}
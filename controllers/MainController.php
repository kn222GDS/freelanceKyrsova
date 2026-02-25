<?php

namespace controllers;

use core\Controller;
use core\Core;

class MainController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function indexAction()
    {

        return $this->render('views/main/index.php', [
            'title' => 'Головна - FreelanceHub'
        ]);
    }


    public function errorAction($code)
    {
        switch ($code){
            case 404: echo 'Error 404. Not Found';
            break;
        }
    }
}
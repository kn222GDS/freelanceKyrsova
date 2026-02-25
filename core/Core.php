<?php

namespace core;

use controllers\MainController;

class Core
{
    private static $instance = null;
    public $app;
    public $requestMethod;
//    public DB $db;
    private function __construct()
    {
       $this->app =[];
    }
    public static function getInstance(){
        if(empty(self::$instance)){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function Initialize()
    {
        $this->db = new DB(DATABASE_HOST, DATABASE_LOGIN, DATABASE_PASSWORD, DATABASE_BASENAME, DATABASE_PORT);

        $this->requestMethod = $_SERVER['REQUEST_METHOD'];
    }

    public function Run()
    {
        session_start();
        $route = $_GET['route'];
        $routeParts = explode('/', $route);
        $moduleName = array_shift($routeParts);
        $actionName = array_shift($routeParts);
        if(empty($moduleName))
            $moduleName = 'main';
        $this->app['moduleName'] = $moduleName;
        if(empty($actionName))
            $actionName = "index";
        $this->app['actionName'] = $actionName;
        $this->app['atribute'] = $routeParts;
        $controllerName = "\\controllers\\".ucfirst($moduleName).'Controller';
        $methodName = $actionName.'Action';
        $statusCode = null;
        if (class_exists($controllerName)) {
            $controller = new $controllerName();

            if (method_exists($controller, $methodName)) {
                $this->app['actionResult'] = $controller->$methodName();
            }
            else
                $statusCode = 404;
        }
        else
            $statusCode = 404;

        $statusType = intval($statusCode / 100);

        if($statusType == 4 || $statusType == 5){
            $main = new MainController();
            $main->errorAction($statusCode);
        }
    }

    public function Done()
    {
        $pathToLatout = 'themes/light/layout.php';
        $tpl = new Template($pathToLatout);
        $tpl->setParam('content', $this->app['actionResult']);
        $html = $tpl->getHTML();
        echo $html;
    }



}
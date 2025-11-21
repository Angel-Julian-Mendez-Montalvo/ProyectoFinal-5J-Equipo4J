<?php

$controller_str = isset($_GET['controller']) ? $_GET['controller'] : 'Home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';


$controllerName = ucfirst($controller_str) . 'Controller';
$controllerFile = "controllers/{$controllerName}.php";


if (!file_exists($controllerFile)) {

    die("Error: El archivo del controlador <b>{$controllerFile}</b> no existe.");
}


require_once $controllerFile;


if (!class_exists($controllerName)) {
    die("Error: La clase <b>{$controllerName}</b> no está definida en el archivo {$controllerFile}.");
}


$controllerObj = new $controllerName();


if (!method_exists($controllerObj, $action)) {
    die("Error: La acción <b>{$action}</b> no existe en el controlador <b>{$controllerName}</b>.");
}


$controllerObj->$action();
?>
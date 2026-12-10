<?php
    

// print $_page;exit;

switch($_page) {
    case '' :
        $_page = 'index';
    case 'orders' :
    case 'calendar' :
    case 'contact' :
    case 'gallery' :
    case 'analytics' :
    case 'login' :
    case 'users' :
        break;
    default : 
        $_page = 'error404';
        break;
}

$model_filename = DIR_MODEL . "model-{$_page}.php";

if (!file_exists($model_filename))
    $model_filename = DIR_MODEL . "model-error404.php";




?>
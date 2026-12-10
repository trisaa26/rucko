<?php

/*
        Kako cu da kontrolisem tok aplikacije:

        Pristup aplikaciji je preko samo jednog fajla, index.php

        Za kontrolu aplikacije cu koristiti URL parametre
        index.php?page=news&action=edit&id=123

    Ocitavanje ulaznih URL parametara 
        page = modul koji se aktivira
        action = tip akcije koji se aktivira
        id = id clanka
    */


    $_id = $_GET['id'] ?? 0;
    $_action = $_GET['action'] ?? 0;
    $_page = $_GET['page'] ?? '';
    $_output = [ // ovde ce biti smesteni podaci koji ce se koristiti za formiranje stranice (view)
        'breadcrumbs' => [], // ovde se smestaju mrvice hleba - putanja do odredjene stranice
        'errors' => [], // ovde se smestaju poruke o greskama
        'messages' => [], // ovde se smestaju poruke o uspesno izvrsenim operacijama
        'confirmation' => false // 
    ]; 
    
    session_start();    

    $_SESSION['loggedin'] = $_SESSION['loggedin'] ?? '';

    define('DIR_ROOT', './');
    
    include(DIR_ROOT . 'config.php');
    include(DIR_ROOT . 'constants.php');
    include(DIR_CORE . 'functions.php');
    include(DIR_CORE . 'controller.php');

    $_db = new mysqli (
                $_config['db']['host'],
                $_config['db']['username'],
                $_config['db']['password'],
                $_config['db']['db_name']
               );
    if ($_db->connect_error) 
        die("Connection failed: " . $_db->connect_error);
    
    include($model_filename);
	
    include(DIR_VIEW . 'page-header.php');
    include(DIR_VIEW . 'page-navigation.php');
    include(DIR_VIEW . 'page-body.php');
    include(DIR_VIEW . 'page-footer.php');
    
?>
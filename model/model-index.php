<?php

    $template_filename = 'model-index.php';
    $page_title = 'Pocetna Stranica';
    $html_module = 'index';
    $breadcrumbs = [];

    // SQL upit – uzimamo samo te ID-jeve
    $sql = "SELECT * FROM `ras_food` ORDER BY RAND() LIMIT 3";
    $result = mysqli_query($_db, $sql);

    $special_foods = [];

    while ($row = mysqli_fetch_assoc($result)) {
        // Generiši naziv slike po formatu galerija0007.jpg
        $food_thumb_filename = sprintf(
            DIR_PUBLIC_IMAGES . 'gallery-%04d-thumb.jpg',
            $row['food_id']
        );

        // Ako slika ne postoji, koristi podrazumevanu
        if (!file_exists($food_thumb_filename)) {
            $food_thumb_filename = IMAGE_NO_THUMB;
        }

        $row['food_thumb_filename'] = $food_thumb_filename;
        $special_foods[] = $row;
    }

    // Dodaj u $_output da view može da koristi
    $_output['page_title'] = $page_title;
    $_output['html_module'] = $html_module;
    $_output['view_filename'] = $template_filename;
    $_output['special_foods'] = $special_foods;
?>


    

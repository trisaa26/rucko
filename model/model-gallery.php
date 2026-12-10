<?php
    $template_filename = 'model-gallery.php';
    $page_title = 'Nasa Galerija';
    $html_module = 'gallery';
    $_output['breadcrumbs'] = [];
    $food_index = [];

    // Administrativni deo: editovanje, brisanje, ubacivanje
    if ( core_auth_user_level(USER_LEVEL_ADMIN) &&
      in_array($_action, ['submit', 'edit', 'delete'])
     ) {
        
        switch ($_action) {
            case 'submit' :
            case 'edit' :
                $article = [];
                $html_module = 'gallery-admin';
                $template_filename= 'model-gallery-admin-edit.php';
                $page_title = $_action == 'submit' ? 'Unos novog jela' : 'Izmena jela';
                $show_form = true;

                if ($_action == 'edit') {

                
                $sql = "SELECT *
                        FROM `ras_food`
                        WHERE `food_id`={$_id}
                        LIMIT 1";
                $result = mysqli_query($_db, $sql);
                $article = mysqli_fetch_assoc($result);

                if (!$article) {
                    $_output['errors'][] = 'Trazeni clanak ne postoji';
                    $_output['admin']['form_hide'] = true;
                    break;
                    }
                }
                if ($_POST) {
                        $article['food_title'] = $_POST['food_title'] ?? '';
                        $article['food_price'] = $_POST['food_price'] ?? 0;
                        $article_image = $_FILES['food_image'];

                        if ($article['food_title'] == '') 
                            $_output['errors'][] = 'Unesite naslov';

                        if (!is_numeric($article['food_price'])) 
                            $_output['errors'][] = 'Cijena mora biti broj';


                if ($article_image['error'] != UPLOAD_ERR_NO_FILE) {

                    if ($article_image['type'] != 'image/jpeg') 
                    $_output['errors'][] = 'Dozvoljene su samo slike jpg file';
                    if ($article_image['error'] != UPLOAD_ERR_OK) 
                    $_output['errors'][] = 'Slika nije ucitana';
                }

                    if(!$_output['errors']) {
                        $sql = ($_action) == 'submit' 
                        ?
                            "INSERT INTO `ras_food` 
                            (`food_title`, `food_price`)
                            VALUES 
                            ('{$article['food_title']}', '{$article['food_price']}')"
                        :
                            "UPDATE `ras_food`
                                SET 
                                    `food_title` = '{$article['food_title']}',
                                    `food_price` = '{$article['food_price']}'
                                WHERE 
                                    `food_id`={$article['food_id']}
                                LIMIT 1
                    ";

                        
                        
                        if (mysqli_query($_db, $sql)) {
                                                        if (
                                $article_image['error'] != UPLOAD_ERR_NO_FILE
                                && $article_image['size'] > 0
                            ) {
                                if ($_action == 'submit')
                                    $_id = mysqli_insert_id($_db);

                                $final_name = sprintf(
                                    DIR_PUBLIC_IMAGES . 'gallery-%s.jpg',
                                    str_pad($_id, 4, '0', STR_PAD_LEFT)
                                );

                                // 🔹 Učitaj originalnu sliku
                                $src_path = $article_image['tmp_name'];
                                $file_info = getimagesize($src_path);

                                if ($file_info !== false) {
                                    $mime = $file_info['mime'];
                                    $orig_w = $file_info[0];
                                    $orig_h = $file_info[1];

                                    switch ($mime) {
                                        case 'image/jpeg':
                                            $src = imagecreatefromjpeg($src_path);
                                            break;
                                        case 'image/png':
                                            $src = imagecreatefrompng($src_path);
                                            break;
                                        case 'image/gif':
                                            $src = imagecreatefromgif($src_path);
                                            break;
                                        default:
                                            $src = null;
                                    }

                                    if ($src) {
                                        $new_w = 870;
                                        $new_h = 660;

                                        $dst = imagecreatetruecolor($new_w, $new_h);

                                        // Ako slika ima transparentnost
                                        if ($mime === 'image/png' || $mime === 'image/gif') {
                                            imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                                            imagealphablending($dst, false);
                                            imagesavealpha($dst, true);
                                        }

                                        // 🔹 Resize na 870x660
                                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_w, $new_h, $orig_w, $orig_h);

                                        // 🔹 Sačuvaj kao JPG (bez obzira na original)
                                        imagejpeg($dst, $final_name, 90);

                                        imagedestroy($src);
                                        imagedestroy($dst);

                                        // 🔹 Napravi thumbnail
                                        $thumb_name = preg_replace('#\.jpg$#', '-thumb.jpg', $final_name);
                                        copy($final_name, $thumb_name);
                                    } else {
                                        // Ako nije validna slika, samo prebaci bez resize
                                        move_uploaded_file($src_path, $final_name);
                                    }
                                }
                            }

                            
                        }

                        core_redirect(FILE_INDEX . '?page=gallery');
                    }
                    
                }
                break;
            case 'delete' :
                if ($_POST) {
                    if (isset($_POST['-action-confirm'])) {
                        $delete_id = (int) $_id;
                        $sql = "DELETE FROM `ras_food` WHERE `food_id`= {$delete_id} LIMIT 1";
                        // print $sql;exit;
                        mysqli_query($_db, $sql);
                            $article_image = sprintf(
                                                        DIR_PUBLIC_IMAGES . 'gallery-%s.jpg',
                                                        str_pad($_id, 4, 0, STR_PAD_LEFT)
                                                    );
                            $article_image_thumb = preg_replace('#\.jpg$#', '-thumb.jpg', $article_image);
                            @unlink($article_image);
                            @unlink($article_image_thumb);
        
                        } 
                        core_redirect(FILE_INDEX . '?page=gallery');
                }
                $template_filename= '';
                $_output['confirmation'] = true;
                $page_title = 'Brisanje sa menija';
                break;
        }
    }

    

    // Prikaz konkretnog clanka
    else if ($_id > 0) {
        $article = [];
        $template_filename = 'model-gallery-article.php';

        $sql = "SELECT *
                FROM ras_food
                WHERE
                    food_id = {$_id}
                    LIMIT 1";
        $result = mysqli_query($_db, $sql);
        $article = mysqli_fetch_assoc($result);

         if ($article) {
    $page_title = $article['food_title'];

    // Putanja do thumb slike
    $article['food_image_filename'] = sprintf(
        DIR_PUBLIC_IMAGES . 'gallery-%s-thumb.jpg',
        str_pad($article['food_id'], 4, '0', STR_PAD_LEFT)
    );

    // Ako thumb ne postoji, koristi no-photo
    if (!file_exists($article['food_image_filename'])) {
        $article['food_image_filename'] = IMAGE_NO_THUMB;
    }

    $_output['article'] = $article;
}


        
    }

    else {
        $food_index = [];

        $sql = "SELECT *
                FROM ras_food
                ORDER BY
                    food_id ASC";
        $result = mysqli_query($_db, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $food_thumb_filename = sprintf(
            DIR_PUBLIC_IMAGES . 'gallery-%s-thumb.jpg',
             str_pad (
                 $row['food_id'],
                 4,
                 '0',
                 STR_PAD_LEFT
                 )
             );
             if (!file_exists($food_thumb_filename))
                $food_thumb_filename = IMAGE_NO_THUMB;

             $row['food_thumb_filename'] = $food_thumb_filename;
             $food_index[] = $row;
        }
    }

    $_output['page_title'] = $page_title;
    $_output['html_module'] = $html_module;
    $_output['view_filename'] = $template_filename;
 
?>
<?php

$template_filename = 'model-orders.php';
$page_title = 'Narudzbine';
$html_module = 'orders';
$breadcrumbs = [];

if (!core_auth_user_level(USER_LEVEL_ADMIN)) {
    // Korisnik NIJE admin → prikazi formu za porudžbinu

    $template_filename = 'model-orders-admin-submit.php';
    $page_title = 'Nova narudžbina';
    $html_module = 'orders-user';

    // Dohvati listu hrane
    $sql = "SELECT * FROM `ras_food` ORDER BY `food_id` ASC";
    $result = mysqli_query($_db, $sql);
    $food_index = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $food_index[] = $row;
    }

    // Ako korisnik pošalje formu
    if ($_POST) {
        $article = [];
        $article['hrana'] = $_POST['hrana'] ?? [];
        $article['kolicina'] = $_POST['kolicina'] ?? [];
        $article['cijena'] = $_POST['cijena'] ?? []; 
        $article['orders_address'] = $_POST['orders_address'] ?? '';

        // Validacija
        if (empty($article['hrana']) || empty($article['kolicina'])) {
            $_output['errors'][] = 'Dodajte bar jednu stavku porudžbine';
        }
        if (empty($article['orders_address'])) {
            $_output['errors'][] = 'Unesite adresu dostave';
        }

        if (!$_output['errors']) {
            $stavke = [];
            $total_price = 0;

            for ($i = 0; $i < count($article['hrana']); $i++) {
                $hrana = $article['hrana'][$i];
                $kolicina = (int)$article['kolicina'][$i];
                $cijena = (float)$article['cijena'][$i];

                $subtotal = $kolicina * $cijena;
                $total_price += $subtotal;

                $stavke[] = [
                    'hrana' => $hrana,
                    'kolicina' => $kolicina,
                    'cijena' => $cijena,
                    'subtotal' => $subtotal
                ];
            }

            $json_order = mysqli_real_escape_string($_db, json_encode($stavke, JSON_UNESCAPED_UNICODE));
            $total_price = number_format($total_price, 2, '.', '');

            // INSERT SA TOTAL CIJENOM
            $sql = "INSERT INTO `ras_orders` (`orders_order`, `orders_address`, `orders_total`) 
                    VALUES ('$json_order', '{$article['orders_address']}', '$total_price')";
            mysqli_query($_db, $sql);

            $_output['messages'][] = 'Vaša narudžbina je uspešno poslata!';
        }
    }
}



// ================= ADMIN PANEL =================
if (core_auth_user_level(USER_LEVEL_ADMIN) && in_array($_action, ['submit', 'edit', 'delete', 'toggle_status'])) {

    switch ($_action) {
        case 'toggle_status':
            header('Content-Type: application/json');

            $data = json_decode(file_get_contents("php://input"), true);
            $order_id = (int)($data['order_id'] ?? 0);

            if ($order_id > 0) {
                $sql = "UPDATE ras_orders 
                        SET orders_status = 1 
                        WHERE orders_id = {$order_id}
                        LIMIT 1";
                mysqli_query($_db, $sql);

                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;

        case 'submit':
        case 'edit':
            $article = [];
            $html_module = 'orders-admin';
            $template_filename = 'model-orders-admin-edit.php';
            $page_title = 'Izmena statusa porudžbine';
            $show_form = true;

            $sql = "SELECT * FROM `ras_orders` WHERE `orders_id`={$_id} LIMIT 1";
            $result = mysqli_query($_db, $sql);
            $article = mysqli_fetch_assoc($result);

            if (!$article) {
                $_output['errors'][] = 'Tražena porudžbina ne postoji';
                $_output['admin']['form_hide'] = true;
                break;
            }

            if ($_POST) {
                $new_status = isset($_POST['orders_status']) ? (int)$_POST['orders_status'] : 0;

                $sql = "UPDATE `ras_orders` 
                        SET `orders_status` = {$new_status}
                        WHERE `orders_id` = {$article['orders_id']}
                        LIMIT 1";
                mysqli_query($_db, $sql);

                core_redirect(FILE_INDEX . '?page=orders');
            }
        break;

        case 'delete':
        break;
    }
}


// Pregled jedne porudžbine
else if ($_id > 0) {
    $article = [];
    $template_filename = 'model-orders-article.php';

    $sql = "SELECT * FROM ras_orders WHERE orders_id = {$_id} LIMIT 1";
    $result = mysqli_query($_db, $sql);
    $article = mysqli_fetch_assoc($result);

    if ($article) {
        $page_title = "Porudžbina #{$article['orders_id']}";
        $breadcrumbs = [
            FILE_INDEX => 'Početna',
            FILE_INDEX . '?page=orders' => 'Porudžbine'
        ];
    }
}

// Pregled svih porudžbina
else {
    $orders_index = [];

    $sql = "SELECT * FROM ras_orders WHERE orders_status = 0 ORDER BY orders_date_time DESC";
    $result = mysqli_query($_db, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        // Ako želiš, možeš dodati "thumbnail" za prikaz
        $row['orders_thumb_filename'] = IMAGE_NO_THUMB; 
        $orders_index[] = $row;
    }
}



// Output za view
$_output['page_title'] = $page_title;
$_output['breadcrumbs'] = $breadcrumbs;
$_output['html_module'] = $html_module;
$_output['view_filename'] = $template_filename;

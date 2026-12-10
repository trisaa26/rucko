<?php

$template_filename = 'model-analytics.php';
$page_title = 'Analitika';
$html_module = 'analytics';
$breadcrumbs = [];

// Samo admin
if (!core_auth_user_level(USER_LEVEL_ADMIN)) {
    core_redirect(FILE_INDEX);
}

// ================== LOAD FOOD PRICES ==================
$food_prices = [];
$sql = "SELECT food_title, food_price FROM ras_food";
$res = mysqli_query($_db, $sql);

while ($f = mysqli_fetch_assoc($res)) {
    $food_prices[$f['food_title']] = $f['food_price'];
}

// ================== LOAD ORDERS ==================
$sql = "SELECT * FROM ras_orders WHERE orders_status = 1";
$res = mysqli_query($_db, $sql);

// Statistika
$total_revenue = 0;
$total_items = 0;
$monthly_revenue = [];
$top_food = [];
$monthly_top_food = [];

// ================== MAIN LOOP ==================
while ($row = mysqli_fetch_assoc($res)) {

    $year  = date('Y', strtotime($row['orders_date_time']));
    $month = date('m', strtotime($row['orders_date_time']));
    $month_key = $year . '-' . $month;

    $items = json_decode($row['orders_order'], true);
    if (!$items) continue;

    foreach ($items as $item) {
        $food = $item['hrana'];
        $qty  = (int)$item['kolicina'];
        $price = $food_prices[$food] ?? 0;
        $sum = $qty * $price;

        // ukupno
        $total_revenue += $sum;
        $total_items += $qty;

        // mjesečni prihod
        if (!isset($monthly_revenue[$month_key])) $monthly_revenue[$month_key] = 0;
        $monthly_revenue[$month_key] += $sum;

        // top hrana ukupno
        if (!isset($top_food[$food])) $top_food[$food] = 0;
        $top_food[$food] += $qty;

        // TOP FOOD PO MJESECU
        if (!isset($monthly_top_food[$month_key][$food])) {
            $monthly_top_food[$month_key][$food] = [
                'qty' => 0,
                'revenue' => 0
            ];
        }

        $monthly_top_food[$month_key][$food]['qty'] += $qty;
        $monthly_top_food[$month_key][$food]['revenue'] += $sum;
    }
}

// ================== SORTIRANJE ==================
ksort($monthly_revenue);
arsort($top_food);

// sortiraj top hranu po mjesecu po količini
foreach ($monthly_top_food as $k => $foods) {
    uasort($foods, function($a, $b){
        return $b['qty'] <=> $a['qty'];
    });
    $monthly_top_food[$k] = $foods;
}
ksort($monthly_top_food);

// ================== OUTPUT ==================
$_output['total_revenue'] = $total_revenue;
$_output['total_items'] = $total_items;
$_output['monthly_revenue'] = $monthly_revenue;
$_output['top_food'] = $top_food;
$_output['monthly_top_food'] = $monthly_top_food;

$_output['page_title'] = $page_title;
$_output['breadcrumbs'] = $breadcrumbs;
$_output['html_module'] = $html_module;
$_output['view_filename'] = $template_filename;

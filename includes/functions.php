<?php
function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function is_post_request() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function calculate_days($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $difference = $start->diff($end)->days;
    return max($difference, 1);
}
?>

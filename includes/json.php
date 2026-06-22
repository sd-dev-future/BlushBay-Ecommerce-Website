<?php
header('Content-Type: application/json');

function input_json() {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function require_user() {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => false,
            'login_required' => true,
            'message' => 'Please login first'
        ]);
        exit();
    }
}

function require_admin() {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ../login.html');
        exit();
    }
}
?>

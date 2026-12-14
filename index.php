<?php
session_start();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$emptyData = [
    'nama' => '',
    'no_kp' => '',
    'email' => '',
    'tarikh_mula' => '',
    'tarikh_tamat' => '',
    'sebab' => ''
];

$data = $emptyData;
$source = $_GET['source'] ?? 'session';
$allowedSources = ['session', 'cookies', 'mysql'];

if (!in_array($source, $allowedSources, true)) {
    $source = 'session';
}

if ($source === 'session' && isset($_SESSION['application_data'])) {
    $data = array_merge($emptyData, $_SESSION['application_data']);
} elseif ($source === 'cookies' && isset($_COOKIE['application_data'])) {
    $cookieData = json_decode($_COOKIE['application_data'], true);
    if (is_array($cookieData)) {
        $data = array_merge($emptyData, $cookieData);
    }
} elseif ($source === 'mysql') {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4',
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $pdo->query("SELECT nama, no_kp, email, tarikh_mula, tarikh_tamat, sebab
                             FROM permohonan WHERE id = 1");
        $mysqlData = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($mysqlData) {
            $data = array_merge($emptyData, $mysqlData);
        }
    } catch (PDOException $e) {
        $_SESSION['system_error'] = 'Sambungan MySQL gagal. Sila semak tetapan pangkalan data.';
    }
}

$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);

if (isset($_SESSION['old_data'])) {
    $data = array_merge($emptyData, $_SESSION['old_data']);
    unset($_SESSION['old_data']);
}

$systemError = $_SESSION['system_error'] ?? '';
unset($_SESSION['system_error']);
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

require 'borang.view.php';
?>

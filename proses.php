<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['nama', 'no_kp', 'email', 'tarikh_mula', 'tarikh_tamat', 'sebab'];
$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$errors = [];

if ($data['nama'] === '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['email'] === '') {
    $errors['email'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'E-mel anda tidak lengkap atau tidak sah.';
}

if ($data['tarikh_mula'] === '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($data['tarikh_tamat'] === '') {
    $errors['tarikh_tamat'] = 'Sila pilih tarikh tamat cuti.';
} elseif ($data['tarikh_mula'] !== '' && $data['tarikh_tamat'] < $data['tarikh_mula']) {
    $errors['tarikh_tamat'] = 'Tarikh tamat mestilah selepas atau sama dengan tarikh mula.';
}

if ($data['sebab'] === '') {
    $errors['sebab'] = 'Sila nyatakan sebab permohonan.';
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_data'] = $data;
    header('Location: index.php');
    exit;
}

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Simpan satu rekod sahaja: INSERT kali pertama, UPDATE untuk penghantaran seterusnya.
    $check = $pdo->query("SELECT COUNT(*) FROM permohonan WHERE id = 1")->fetchColumn();

    if ((int)$check === 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO permohonan
             (id, nama, no_kp, email, tarikh_mula, tarikh_tamat, sebab)
             VALUES (1, :nama, :no_kp, :email, :tarikh_mula, :tarikh_tamat, :sebab)"
        );
    } else {
        $stmt = $pdo->prepare(
            "UPDATE permohonan SET
             nama = :nama,
             no_kp = :no_kp,
             email = :email,
             tarikh_mula = :tarikh_mula,
             tarikh_tamat = :tarikh_tamat,
             sebab = :sebab
             WHERE id = 1"
        );
    }

    $stmt->execute($data);

    $_SESSION['application_data'] = $data;
    setcookie(
        'application_data',
        json_encode($data, JSON_UNESCAPED_UNICODE),
        [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    $_SESSION['success'] = 'Permohonan berjaya disimpan.';
    header('Location: index.php?source=session');
    exit;

} catch (PDOException $e) {
    $_SESSION['old_data'] = $data;
    $_SESSION['system_error'] = 'Data tidak dapat disimpan. Sila semak sambungan dan jadual MySQL.';
    header('Location: index.php');
    exit;
}

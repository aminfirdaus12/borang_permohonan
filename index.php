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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan Cuti Pelajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="index.php?source=session" class="btn btn-outline-primary">Session</a>
            <a href="index.php?source=cookies" class="btn btn-outline-primary">Cookies</a>
            <a href="index.php?source=mysql" class="btn btn-outline-primary">MySQL</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                <h2 class="text-center mb-4">Borang Permohonan Cuti Pelajar</h2>

                <?php if ($success !== ''): ?>
                    <div class="alert alert-success"><?= h($success) ?></div>
                <?php endif; ?>

                <?php if ($systemError !== ''): ?>
                    <div class="alert alert-danger"><?= h($systemError) ?></div>
                <?php endif; ?>

                <form action="proses.php" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               id="nama" name="nama" value="<?= h($data['nama']) ?>">
                        <?php if (isset($errors['nama'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="no_kp" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>"
                               id="no_kp" name="no_kp" maxlength="12" value="<?= h($data['no_kp']) ?>">
                        <?php if (isset($errors['no_kp'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['no_kp']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                        <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               id="email" name="email" value="<?= h($data['email']) ?>">
                        <?php if (isset($errors['email'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="tarikh_mula" class="form-label">Tarikh Mula Cuti <span class="text-danger">*</span></label>
                        <input type="date" class="form-control <?= isset($errors['tarikh_mula']) ? 'is-invalid' : '' ?>"
                               id="tarikh_mula" name="tarikh_mula" value="<?= h($data['tarikh_mula']) ?>">
                        <?php if (isset($errors['tarikh_mula'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['tarikh_mula']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="tarikh_tamat" class="form-label">Tarikh Tamat Cuti <span class="text-danger">*</span></label>
                        <input type="date" class="form-control <?= isset($errors['tarikh_tamat']) ? 'is-invalid' : '' ?>"
                               id="tarikh_tamat" name="tarikh_tamat" value="<?= h($data['tarikh_tamat']) ?>">
                        <?php if (isset($errors['tarikh_tamat'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['tarikh_tamat']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="sebab" class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                        <textarea class="form-control <?= isset($errors['sebab']) ? 'is-invalid' : '' ?>"
                                  id="sebab" name="sebab" rows="4"><?= h($data['sebab']) ?></textarea>
                        <?php if (isset($errors['sebab'])): ?>
                            <div class="text-danger small mt-1"><?= h($errors['sebab']) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

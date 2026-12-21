<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage  = 'admin';
$noindexPage = true;
$pageTitle   = 'Doctor Admin | ' . t('brandName');

if (isset($_GET['logout'])) {
    unset($_SESSION['tvec_admin']);
    header('Location: admin.php');
    exit;
}

$secrets = get_local_secrets();
$adminHash = (string) ($secrets['admin_password_hash'] ?? '');
$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $loginError = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security token check failed.';
    } elseif ($adminHash === '') {
        $loginError = is_bn()
            ? 'অ্যাডমিন পাসওয়ার্ড কনফিগার করা হয়নি (config/config.local.php)।'
            : 'Admin password hash is not configured in config/config.local.php.';
    } elseif (password_verify((string) ($_POST['password'] ?? ''), $adminHash)) {
        session_regenerate_id(true);
        $_SESSION['tvec_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $loginError = is_bn() ? 'পাসওয়ার্ড সঠিক নয়।' : 'Incorrect password.';
    }
}

$isLogged = !empty($_SESSION['tvec_admin']);
if ($isLogged && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die('CSRF validation failed');
    }
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'update_status') {
        update_appointment_status((string) ($_POST['id'] ?? ''), (string) ($_POST['status'] ?? 'pending'));
    } elseif ($action === 'delete_appt') {
        delete_appointment((string) ($_POST['id'] ?? ''));
    }
}

$appointments = $isLogged ? get_appointments() : [];
$messages     = $isLogged ? get_messages() : [];

require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container">
        <?php if (!$isLogged): ?>
            <div class="admin-login-box">
                <h1><?= is_bn() ? 'চিকিৎসক / অ্যাডমিন লগইন' : 'Doctor Admin Login' ?></h1>
                <?php if ($loginError !== ''): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($loginError) ?></p>
                <?php endif; ?>
                <form method="POST" action="admin.php" class="stack-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="admin_login">
                    <div class="field">
                        <label for="admin-pass"><?= is_bn() ? 'পাসওয়ার্ড' : 'Password' ?></label>
                        <input id="admin-pass" type="password" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-full"><?= is_bn() ? 'লগইন করুন' : 'Login' ?></button>
                </form>
            </div>
        <?php else: ?>
            <div class="section-head-split">
                <h1><?= is_bn() ? 'সিরিয়াল ও বার্তা ব্যবস্থাপনা' : 'Clinic Management' ?></h1>
                <a href="admin.php?logout=1" class="btn btn-outline"><?= is_bn() ? 'লগআউট' : 'Logout' ?></a>
            </div>

            <div class="admin-panel">
                <h2><?= is_bn() ? 'সিরিয়ালের তালিকা' : 'Appointments' ?> (<?= count($appointments) ?>)</h2>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Serial</th>
                                <th>Patient</th>
                                <th>Chamber / Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $a):
                                $st = status_meta((string) ($a['status'] ?? 'pending'));
                            ?>
                                <tr>
                                    <td><strong><?= e((string) ($a['serial_code'] ?? '')) ?></strong></td>
                                    <td>
                                        <strong><?= e((string) ($a['name'] ?? '')) ?></strong><br>
                                        <span><?= e((string) ($a['phone'] ?? '')) ?> • <?= e((string) ($a['age'] ?? '')) ?></span>
                                    </td>
                                    <td><?= e(ucfirst((string) ($a['chamber'] ?? 'dinajpur'))) ?> • <?= e((string) ($a['date'] ?? '')) ?></td>
                                    <td><span class="status-tag status-<?= e($st['tone']) ?>"><?= e($st[APP_LANG]) ?></span></td>
                                    <td>
                                        <form method="POST" action="admin.php" class="inline-actions">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e((string) ($a['id'] ?? '')) ?>">
                                            <input type="hidden" name="action" value="update_status">
                                            <button name="status" value="confirmed" class="btn-mini btn-mini-ok">Confirm</button>
                                            <button name="status" value="completed" class="btn-mini btn-mini-done">Done</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-panel">
                <h2><?= is_bn() ? 'রোগীদের বার্তা' : 'Contact Messages' ?> (<?= count($messages) ?>)</h2>
                <ul class="clean-list">
                    <?php foreach ($messages as $m): ?>
                        <li>
                            <strong><?= e((string) ($m['name'] ?? '')) ?></strong>
                            (<?= e((string) ($m['phone'] ?? '')) ?>) —
                            <span><?= e((string) ($m['message'] ?? '')) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

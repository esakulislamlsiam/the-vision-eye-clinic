<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'admin';
$pageTitle  = 'Doctor Admin | ' . t('brandName');

if (isset($_GET['logout'])) {
    unset($_SESSION['tvec_admin']);
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    if (hash_equals(CLINIC_CONFIG['admin_password'], (string) ($_POST['password'] ?? ''))) {
        $_SESSION['tvec_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = is_bn() ? 'পাসওয়ার্ড সঠিক নয়।' : 'Incorrect password.';
}

$isLogged = !empty($_SESSION['tvec_admin']);
if ($isLogged && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        die('CSRF failed');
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
$slots        = get_time_slots();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 bg-slate-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!$isLogged): ?>
            <div class="max-w-md mx-auto bg-white rounded-2xl p-8 border border-slate-200 shadow-sm">
                <h1 class="font-heading font-bold text-2xl text-clinicBlue text-center mb-4">
                    <?= is_bn() ? 'ডাক্তার / অ্যাডমিন লগইন' : 'Doctor Admin Login' ?>
                </h1>
                <?php if ($loginError !== ''): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3 text-sm mb-4"><?= e($loginError) ?></div>
                <?php endif; ?>
                <form method="POST" action="admin.php" class="space-y-4">
                    <input type="hidden" name="action" value="admin_login">
                    <input type="password" name="password" required placeholder="Password (vision@2026)" class="w-full px-4 py-3 rounded-xl border border-slate-300 outline-none focus:border-clinicBlue">
                    <button type="submit" class="w-full bg-clinicBlue hover:bg-clinicBlue-dark text-white font-heading font-bold py-3 rounded-xl">Login</button>
                </form>
            </div>
        <?php else: ?>
            <div class="flex items-center justify-between mb-6">
                <h1 class="font-heading font-bold text-2xl text-charcoal"><?= is_bn() ? 'অ্যাপয়েন্টমেন্ট ও বার্তা প্যানেল' : 'Clinic Management' ?></h1>
                <a href="admin.php?logout=1" class="bg-white border border-slate-300 px-4 py-2 rounded-xl text-sm font-semibold">Logout</a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 overflow-x-auto">
                <h2 class="font-heading font-bold text-lg text-clinicBlue mb-4">Appointments (<?= count($appointments) ?>)</h2>
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-slate-200 text-slate-600">
                        <tr><th class="py-2 pr-4">Serial</th><th class="py-2 pr-4">Patient</th><th class="py-2 pr-4">Chamber / Date</th><th class="py-2 pr-4">Status</th><th class="py-2">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($appointments as $a): $st = status_meta((string) ($a['status'] ?? 'pending')); ?>
                            <tr>
                                <td class="py-3 pr-4 font-bold text-clinicBlue"><?= e($a['serial_code']) ?></td>
                                <td class="py-3 pr-4"><strong><?= e($a['name']) ?></strong><br><span class="text-xs text-slate-500"><?= e($a['phone']) ?> • <?= e($a['age']) ?></span></td>
                                <td class="py-3 pr-4"><?= e(ucfirst($a['chamber'] ?? 'dinajpur')) ?> • <?= e($a['date']) ?></td>
                                <td class="py-3 pr-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= e($st['cls']) ?>"><?= e($st[APP_LANG]) ?></span></td>
                                <td class="py-3">
                                    <form method="POST" action="admin.php" class="inline-flex gap-1">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= e($a['id']) ?>">
                                        <input type="hidden" name="action" value="update_status">
                                        <button name="status" value="confirmed" class="px-2 py-1 rounded bg-emerald-100 text-emerald-800 text-xs font-bold">Confirm</button>
                                        <button name="status" value="completed" class="px-2 py-1 rounded bg-sky-100 text-sky-800 text-xs font-bold">Done</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-heading font-bold text-lg text-clinicBlue mb-3">Contact Messages (<?= count($messages) ?>)</h2>
                <?php foreach ($messages as $m): ?>
                    <div class="border-b border-slate-100 py-3 text-sm">
                        <strong><?= e($m['name']) ?></strong> (<?= e($m['phone']) ?>) — <span class="text-slate-600"><?= e($m['message']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

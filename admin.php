<?php
require_once 'config/database.php';
require_once 'config/app.php';
require_once 'includes/functions.php';

require_login();

if (!is_admin()) {
    http_response_code(403);
    exit('غير مصرح لك بالدخول.');
}

$pageTitle = 'إدارة المستخدمين';

$q = $pdo->query(
    'SELECT id, name, email, role, created_at
     FROM users
     ORDER BY id DESC'
);

$users = $q->fetchAll();

require 'includes/header.php';
?>

<div class="container">
    <h1>إدارة المستخدمين</h1>
    <p>لوحة مدير CyberShield SOC</p>

    <table>
        <thead>
            <tr>
                <th>رقم</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الصلاحية</th>
                <th>تاريخ التسجيل</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= e($user['id']) ?></td>
                <td><?= e($user['name']) ?></td>
                <td><?= e($user['email']) ?></td>
                <td><?= e($user['role']) ?></td>
                <td><?= e($user['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'includes/footer.php'; ?>

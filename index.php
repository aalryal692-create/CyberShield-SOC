<?php
require_once 'config/database.php';
require_once 'config/app.php';
require_once 'includes/functions.php';
$pageTitle = 'لوحة التحكم';
$total = (int)$pdo->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
$new = (int)$pdo->query("SELECT COUNT(*) FROM incidents WHERE status='new'")->fetchColumn();
$critical = (int)$pdo->query("SELECT COUNT(*) FROM incidents WHERE severity='critical' AND status!='resolved'")->fetchColumn();
$resolved = (int)$pdo->query("SELECT COUNT(*) FROM incidents WHERE status='resolved'")->fetchColumn();
$recent = $pdo->query("SELECT id,title,severity,status,created_at FROM incidents ORDER BY created_at DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<section class="page-heading"><div><div class="eyebrow">SECURITY OPERATIONS CENTER</div><h1>لوحة التحكم <span class="accent">/ SOC</span></h1><p>نظرة عامة على الحوادث والتهديدات الأمنية في مساحة العمل.</p></div><a class="btn btn-primary" href="incident-create.php">＋ تسجيل حادث جديد</a></section>
<div class="welcome-banner"><div><span class="banner-kicker">CYBERSHIELD MONITOR</span><h2>راقب. حلّل. استجب.</h2><p>منصة تجريبية لتنظيم البلاغات الأمنية ومتابعة الاستجابة للحوادث.</p></div><div class="banner-icon">🛡</div></div>
<div class="stats-grid">
 <div class="stat-card"><span class="stat-icon blue">▦</span><span class="stat-label">إجمالي الحوادث</span><strong><?= $total ?></strong><small>جميع البلاغات المسجلة</small></div>
 <div class="stat-card"><span class="stat-icon orange">◉</span><span class="stat-label">حوادث جديدة</span><strong><?= $new ?></strong><small>تحتاج إلى مراجعة</small></div>
 <div class="stat-card"><span class="stat-icon red">⚠</span><span class="stat-label">تهديدات حرجة مفتوحة</span><strong><?= $critical ?></strong><small>أولوية استجابة عالية</small></div>
 <div class="stat-card"><span class="stat-icon green">✓</span><span class="stat-label">حوادث محلولة</span><strong><?= $resolved ?></strong><small>تم إغلاقها بنجاح</small></div>
</div>
<div class="content-grid"><section class="panel"><div class="panel-heading"><div><h3>أحدث الحوادث</h3><p>آخر البلاغات التي تم تسجيلها</p></div><a href="incidents.php" class="text-link">عرض الكل ←</a></div>
<?php if (!$recent): ?><div class="empty-state"><div>◎</div><h4>لا توجد حوادث بعد</h4><p>ابدأ بتسجيل حادث أمني جديد.</p><a class="btn btn-primary" href="incident-create.php">تسجيل حادث</a></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>الحادث</th><th>الخطورة</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><a class="table-title" href="incident-view.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a><small>#<?= (int)$r['id'] ?></small></td><td><span class="severity <?= e($r['severity']) ?>"><?= e(severity_label($r['severity'])) ?></span></td><td><span class="status <?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td><td><?= e(date('Y-m-d', strtotime($r['created_at']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<section class="panel side-panel"><div class="panel-heading"><div><h3>مؤشرات أمنية</h3><p>إرشادات سريعة لفريق الاستجابة</p></div></div><div class="security-tip"><span>01</span><div><strong>تحقق من البلاغ</strong><p>اجمع الأدلة الأولية قبل تغيير حالة الحادث.</p></div></div><div class="security-tip"><span>02</span><div><strong>حدّد مستوى الخطورة</strong><p>قيّم التأثير واحتمالية حدوث الضرر.</p></div></div><div class="security-tip"><span>03</span><div><strong>وثّق الاستجابة</strong><p>اكتب الإجراءات والنتائج لتسهيل المراجعة.</p></div></div><a class="btn btn-outline full-width" href="risk.php">فتح تقييم المخاطر</a></section></div>
<?php require 'includes/footer.php'; ?>

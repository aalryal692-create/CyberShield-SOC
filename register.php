<?php
require_once 'config/database.php'; require_once 'config/app.php'; require_once 'includes/functions.php';
$pageTitle='إنشاء حساب'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) $error='أدخل الاسم والبريد وكلمة مرور لا تقل عن 8 أحرف.';
 else {
  $q=$pdo->prepare('SELECT id FROM users WHERE email=?'); $q->execute([$email]);
  if($q->fetch()) $error='هذا البريد مسجل مسبقًا.';
  else { $q=$pdo->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)'); $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'user']); $_SESSION['user_id']=(int)$pdo->lastInsertId(); $_SESSION['user_name']=$name; $_SESSION['user_email']=$email; $_SESSION['user_role']='user'; header('Location: index.php'); exit; }
 }
}
require 'includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-card"><div class="auth-logo">CS</div><div class="eyebrow">JOIN CYBERSHIELD</div><h1>إنشاء حساب جديد</h1><p>أنشئ حسابًا للوصول إلى مساحة العمل الأمنية.</p><?php if($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>الاسم الكامل<input name="name" required maxlength="100" value="<?= e($_POST['name']??'') ?>"></label><label>البريد الإلكتروني<input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></label><label>كلمة المرور<input type="password" name="password" required minlength="8"></label><button class="btn btn-primary full-width">إنشاء الحساب</button></form><div class="auth-bottom">لديك حساب؟ <a href="login.php">سجّل الدخول</a></div></div></div>
<?php require 'includes/footer.php'; ?>

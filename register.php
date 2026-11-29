<?php
require_once __DIR__ . '/config/config.php';
start_session();
if (!empty($_SESSION['customer_id'])) { header('Location: customer/dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $mobile = preg_replace('/[\s()+\-]/', '', (string)($_POST['mobile'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name)>100) $error='Enter your name (up to 100 characters).';
    elseif (!preg_match('/^[0-9]{8,15}$/',$mobile)) $error='Enter a valid mobile number (8–15 digits).';
    elseif (strlen($password)<8) $error='Password must be at least 8 characters.';
    else {
        try {
            $s=db()->prepare('INSERT INTO customers(full_name,mobile,email,password_hash) VALUES(?,?,?,?)');
            $s->execute([$name,$mobile,$email!==''?$email:null,password_hash($password,PASSWORD_DEFAULT)]);
            session_regenerate_id(true); $_SESSION['customer_id']=(int)db()->lastInsertId();
            header('Location: customer/dashboard.php'); exit;
        } catch (PDOException $e) { $error=$e->getCode()==='23000'?'This mobile number already has an account. Please log in.':'Registration could not be completed.'; }
    }
}
$token=csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Join PerkNest</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="nav"><a class="logo" href="index.php">PERK<b>NEST</b></a><div class="nav-links"><a href="login.php">Customer login</a></div></header>
<section class="form-card"><h1>Create your rewards account</h1><p class="sub">Your mobile number identifies your account and keeps your points together.</p><?php if($error): ?><div class="message error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e($token)?>"><label>Full name</label><input name="name" maxlength="100" required value="<?=e($_POST['name']??'')?>"><label>Mobile number</label><input name="mobile" maxlength="20" required placeholder="10 digit mobile number" value="<?=e($_POST['mobile']??'')?>"><label>Email (optional)</label><input name="email" type="email" maxlength="190" value="<?=e($_POST['email']??'')?>"><label>Create password</label><input name="password" type="password" minlength="8" required><button class="btn">Create account →</button></form><p class="login-links">Already registered? <a href="login.php">Log in</a></p></section></body></html>

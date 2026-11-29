<?php
require_once __DIR__ . '/config/config.php';
start_session();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $mobile=preg_replace('/[\s()+\-]/','',(string)($_POST['mobile']??''));
    $s=db()->prepare('SELECT id,password_hash FROM customers WHERE mobile=?');$s->execute([$mobile]);$u=$s->fetch();
    if($u && password_verify((string)($_POST['password']??''),$u['password_hash'])){
        session_regenerate_id(true);$_SESSION['customer_id']=(int)$u['id'];header('Location: customer/dashboard.php');exit;
    }$error='Mobile number or password is incorrect.';
}
$token=csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Customer Login</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="nav"><a class="logo" href="index.php">PERK<b>NEST</b></a><div class="nav-links"><a href="register.php">Create account</a></div></header><section class="form-card"><h1>Welcome back</h1><p class="sub">Log in to check your points and redeem rewards.</p><?php if($error): ?><div class="message error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e($token)?>"><label>Mobile number</label><input name="mobile" required><label>Password</label><input name="password" type="password" required><button class="btn">Log in →</button></form><p class="login-links">New here? <a href="register.php">Create an account</a></p></section></body></html>

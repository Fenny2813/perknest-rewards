<?php
require_once __DIR__ . '/../config/config.php';start_session();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    if(ADMIN_PASSWORD_HASH!=='' && password_verify((string)($_POST['password']??''),ADMIN_PASSWORD_HASH)){
        session_regenerate_id(true);$_SESSION['admin']=true;header('Location: index.php');exit;
    }$error='Login failed. Check the password, or set ADMIN_PASSWORD_HASH in the server environment.';
}
$token=csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Factory Admin Login</title><link rel="stylesheet" href="../assets/style.css"></head><body><header class="nav"><a class="logo" href="../index.php">PERK<b>NEST</b></a></header><section class="form-card"><span class="eyebrow">FACTORY CONTROL CENTRE</span><h1>Owner sign in</h1><p class="sub">Access code batches, customer activity and reward fulfilment.</p><?php if($error):?><div class="message error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e($token)?>"><label>Admin password</label><input name="password" type="password" required><button class="btn">Enter dashboard →</button></form></section></body></html>

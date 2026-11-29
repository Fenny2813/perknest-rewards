<?php
require_once __DIR__ . '/../config/config.php';require_customer();
$pdo=db();$customerId=(int)$_SESSION['customer_id'];$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $code=strtoupper(preg_replace('/[\s\-]/','',(string)($_POST['code']??'')));
    if(!preg_match('/^[A-HJ-NP-Z2-9]{12}$/',$code)) $error='Enter the 12-character code printed inside your product box.';
    else {
        $ipHash=hash('sha256', (string)($_SERVER['REMOTE_ADDR']??'unknown') . envv('APP_RATE_SALT','local-demo-salt-change-me'));
        $pdo->prepare('DELETE FROM security_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)')->execute();
        $rate=$pdo->prepare('SELECT COUNT(*) FROM security_attempts WHERE ip_hash=? AND attempted_at > (NOW() - INTERVAL 1 HOUR)');$rate->execute([$ipHash]);
        if((int)$rate->fetchColumn()>=10) $error='Too many attempts. Please wait and try again later.';
        else {
            $pdo->prepare('INSERT INTO security_attempts(ip_hash) VALUES(?)')->execute([$ipHash]);
            try {
                $pdo->beginTransaction();
                $hash=hash('sha256',$code);
                $find=$pdo->prepare("SELECT p.id,p.batch_id,b.points_value,b.batch_name FROM product_codes p JOIN code_batches b ON b.id=p.batch_id WHERE p.code_hash=? AND p.status='unused' FOR UPDATE");
                $find->execute([$hash]);$row=$find->fetch();
                if(!$row){$pdo->rollBack();$error='This code is invalid, already used or disabled.';}
                else {
                    $mark = $pdo->prepare("UPDATE product_codes SET status='redeemed',redeemed_by=?,redeemed_at=NOW() WHERE id=? AND status='unused'");
                    $mark->execute([$customerId,$row['id']]);
                    if ($mark->rowCount() !== 1) {
                        $pdo->rollBack();
                        $error = 'This code has already been claimed. Please check the code inside another box.';
                    } else {
                    $pdo->prepare("INSERT INTO points_ledger(customer_id,points_delta,entry_type,reference_id,note) VALUES(?,?,'earn',?,?)")
                        ->execute([$customerId,(int)$row['points_value'],(int)$row['id'],'Product box code · '.$row['batch_name']]);
                    $pdo->commit();$success='Success! '.(int)$row['points_value'].' points have been added to your account.';
                    }
                }
            } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Code claim error: '.$e->getMessage());$error='We could not process this code. Please try again.';}
        }
    }
}
$balance=points_balance($pdo,$customerId);$token=csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Claim Box Code</title><link rel="stylesheet" href="../assets/style.css"></head><body><header class="nav"><a class="logo" href="../index.php">PERK<b>NEST</b></a><div class="nav-links"><a href="dashboard.php">My account</a><a href="rewards.php">Rewards</a><a href="logout.php">Log out</a></div></header><section class="form-card"><span class="eyebrow">UNLOCK YOUR BOX POINTS</span><h1>Enter your box code</h1><p class="sub">Find the one-time scratch code printed inside an eligible product box. Each code can be claimed only once.</p><div class="message">Current balance: <strong><?=number_format($balance)?> points</strong></div><?php if($error):?><div class="message error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="message"><?=e($success)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e($token)?>"><label>12-character product code</label><input name="code" maxlength="12" minlength="12" pattern="[A-HJ-NP-Z2-9]{12}" placeholder="XXXX XXXX XXXX" autocomplete="off" required><p class="hint">Codes are case-insensitive. Do not share your unused code with anyone.</p><button class="btn">Verify code & earn points →</button></form></section></body></html>

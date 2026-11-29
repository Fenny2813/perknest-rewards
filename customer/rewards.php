<?php
require_once __DIR__ . '/../config/config.php';require_customer();
$pdo=db();$customerId=(int)$_SESSION['customer_id'];$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();$rewardId=filter_input(INPUT_POST,'reward_id',FILTER_VALIDATE_INT);
    try{
        $pdo->beginTransaction();
        $cust=$pdo->prepare('SELECT id FROM customers WHERE id=? FOR UPDATE');$cust->execute([$customerId]);$cust->fetch();
        $r=$pdo->prepare('SELECT * FROM rewards WHERE id=? AND active=1 FOR UPDATE');$r->execute([$rewardId]);$reward=$r->fetch();
        $balance=points_balance($pdo,$customerId);
        if(!$reward){$pdo->rollBack();$error='This reward is not available.';}
        elseif((int)$reward['stock']<1){$pdo->rollBack();$error='This reward is currently out of stock.';}
        elseif($balance<(int)$reward['points_cost']){$pdo->rollBack();$error='You do not have enough points for this reward.';}
        else{
            $pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=? AND stock>0')->execute([$rewardId]);
            $ref='RW'.strtoupper(bin2hex(random_bytes(5)));
            $pdo->prepare("INSERT INTO reward_redemptions(customer_id,reward_id,points_spent,status,redemption_ref) VALUES(?,?,?,'requested',?)")->execute([$customerId,$rewardId,$reward['points_cost'],$ref]);
            $redemptionId=(int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO points_ledger(customer_id,points_delta,entry_type,reference_id,note) VALUES(?,?,'redeem',?,?)")->execute([$customerId,-(int)$reward['points_cost'],$redemptionId,'Reward redemption · '.$reward['title']]);
            $pdo->commit();$success='Reward requested. Your reference is '.$ref.'. The factory will confirm fulfilment.';
        }
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Reward redemption error: '.$e->getMessage());$error='Could not redeem this reward. Please try again.';}
}
$balance=points_balance($pdo,$customerId);$rewards=$pdo->query('SELECT * FROM rewards WHERE active=1 ORDER BY points_cost')->fetchAll();$token=csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Redeem Rewards</title><link rel="stylesheet" href="../assets/style.css"></head><body><header class="nav"><a class="logo" href="../index.php">PERK<b>NEST</b></a><div class="nav-links"><a href="dashboard.php">My account</a><a href="claim.php">Claim code</a><a href="logout.php">Log out</a></div></header><main class="wrap"><span class="eyebrow">THE REWARD STORE</span><h1 style="font-size:32px">Choose something good.</h1><p class="sub">Available balance: <span class="points-pill"><?=number_format($balance)?> points</span></p><?php if($error):?><div class="message error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="message"><?=e($success)?></div><?php endif;?><section class="reward-grid"><?php foreach($rewards as $r):?><article class="reward-card"><span class="eyebrow">PERKNEST REWARD</span><h3><?=e($r['title'])?></h3><p><?=e($r['description'])?></p><div class="cost"><?=number_format($r['points_cost'])?> pts</div><p>Stock: <?=number_format($r['stock'])?></p><form method="post"><input type="hidden" name="csrf_token" value="<?=e($token)?>"><input type="hidden" name="reward_id" value="<?=$r['id']?>"><button class="btn" <?=$r['stock']<1||$balance<$r['points_cost']?'disabled':''?>>Redeem reward →</button></form></article><?php endforeach;?></section></main></body></html>

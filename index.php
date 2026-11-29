<?php
require_once __DIR__ . '/config/config.php';
start_session();
if (!empty($_SESSION['customer_id'])) { header('Location: customer/dashboard.php'); exit; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PerkNest | Rewards that come in every box</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="nav"><a class="logo" href="index.php">PERK<b>NEST</b></a><div class="nav-links"><a href="login.php">Customer login</a><a href="register.php">Join rewards</a><a href="admin/login.php">Factory admin</a></div></header>
<main class="wrap"><section class="hero"><span class="eyebrow">THE BOX-TO-REWARD PROGRAM</span><h1>Every box brings<br>you closer to a reward.</h1><p>Buy participating products, find the unique reward code inside the box, and collect points. Redeem your points for vouchers and factory gifts.</p><div class="actions"><a class="btn" href="register.php">Create customer account →</a><a class="btn secondary" href="login.php">I already have an account</a></div></section>
<section class="grid"><article class="stat"><small>01 · BUY</small><strong>Get a box</strong><p class="muted">Purchase an eligible product from a participating seller.</p></article><article class="stat"><small>02 · ENTER</small><strong>Scan / Type</strong><p class="muted">Enter the one-time code printed inside the product box.</p></article><article class="stat"><small>03 · REDEEM</small><strong>Earn rewards</strong><p class="muted">Collect points and exchange them for available rewards.</p></article></section>
<section class="section-head"><div><h2>Simple, secure, rewarding.</h2><p>One code can be claimed once, by one customer account.</p></div></section></main><footer class="footer">PERKNEST · CUSTOMER REWARDS PLATFORM</footer></body></html>

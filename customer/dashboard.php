
<?php
require_once __DIR__ . '/../config/config.php';

// Start customer session
start_session();

// Check customer login
if (empty($_SESSION['customer_id'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = db();
$id = (int) $_SESSION['customer_id'];

// Get customer details
$stmt = $pdo->prepare(
    "SELECT id, full_name, mobile, created_at
     FROM customers
     WHERE id = ?"
);

$stmt->execute([$id]);
$customer = $stmt->fetch();

// Check whether customer exists
if (!$customer) {
    unset($_SESSION['customer_id']);
    header('Location: ../login.php');
    exit;
}

// Get available points
$balance = points_balance($pdo, $id);

// Get points history
$historyStmt = $pdo->prepare(
    "SELECT points_delta, entry_type, note, created_at
     FROM points_ledger
     WHERE customer_id = ?
     ORDER BY id DESC
     LIMIT 12"
);

$historyStmt->execute([$id]);
$history = $historyStmt->fetchAll();

// Get recent claimed boxes
$codesStmt = $pdo->prepare(
    "SELECT p.redeemed_at,
            b.batch_name,
            b.points_value
     FROM product_codes p
     JOIN code_batches b ON b.id = p.batch_id
     WHERE p.redeemed_by = ?
     ORDER BY p.redeemed_at DESC
     LIMIT 5"
);

$codesStmt->execute([$id]);
$codes = $codesStmt->fetchAll();

$memberSince = !empty($customer['created_at'])
    ? date('M Y', strtotime($customer['created_at']))
    : 'New Member';

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>My PerkNest Account</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header class="nav">

    <a class="logo" href="../index.php">
        PERK<b>NEST</b>
    </a>

    <div class="nav-links">
        <a href="claim.php">Claim a code</a>
        <a href="rewards.php">Rewards</a>
        <a href="logout.php">Log out</a>
    </div>

</header>


<main class="wrap">

    <!-- Customer Welcome -->

    <div class="customer-head">

        <div>

            <span class="eyebrow">
                CUSTOMER ACCOUNT
            </span>

            <h1>
                Hello,
                <?= htmlspecialchars(
                    (string)($customer['full_name'] ?? ''),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
                👋
            </h1>

            <p class="sub">
                Your purchases turn into points.
                Keep collecting.
            </p>

        </div>

        <a class="btn" href="claim.php">
            + Enter box code
        </a>

    </div>


    <!-- Customer Statistics -->

    <section class="grid">

        <article class="stat">

            <small>AVAILABLE POINTS</small>

            <strong>
                <?= number_format($balance) ?>
            </strong>

            <p class="muted">
                Ready to redeem
            </p>

        </article>


        <article class="stat">

            <small>BOXES CLAIMED</small>

            <strong>
                <?= count($codes) ?>
            </strong>

            <p class="muted">
                Recent claims shown below
            </p>

        </article>


        <article class="stat">

            <small>MEMBER SINCE</small>

            <strong>
                <?= htmlspecialchars($memberSince) ?>
            </strong>

            <p class="muted">
                <?= htmlspecialchars(
                    (string)($customer['mobile'] ?? ''),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

        </article>

    </section>


    <!-- Points History -->

    <div class="section-head">

        <div>

            <h2>Points activity</h2>

            <p>
                Every earned and redeemed point is recorded.
            </p>

        </div>

    </div>


    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>DATE</th>
                    <th>ACTIVITY</th>
                    <th>DETAIL</th>
                    <th>POINTS</th>
                </tr>

            </thead>


            <tbody>

                <?php if (count($history) > 0): ?>

                    <?php foreach ($history as $h): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    date('d M Y', strtotime($h['created_at']))
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    ucfirst((string)$h['entry_type'])
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    (string)($h['note'] ?? ''),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>

                                <strong>
                                    <?= ((int)$h['points_delta'] > 0)
                                        ? '+'
                                        : '' ?>

                                    <?= (int)$h['points_delta'] ?>
                                </strong>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">
                            No activity yet.
                            Claim your first box code!
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Recent Box Claims -->

    <div class="section-head">

        <div>
            <h2>Recent box claims</h2>
        </div>

    </div>


    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>CLAIMED ON</th>
                    <th>CODE BATCH</th>
                    <th>POINTS EARNED</th>
                </tr>

            </thead>


            <tbody>

                <?php if (count($codes) > 0): ?>

                    <?php foreach ($codes as $c): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    date(
                                        'd M Y H:i',
                                        strtotime($c['redeemed_at'])
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    (string)$c['batch_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                +<?= (int)$c['points_value'] ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3">
                            No box codes claimed yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>


<footer class="footer">

    PERKNEST · YOUR POINTS, YOUR REWARDS

</footer>

</body>
</html>

<?php
$user = "Mark";

$greet = "Hello";

if (!empty($user)) {
    $greet = "Welcome back, " . $user;
}
$product = "Joola Signature Paddles";
$cost = 299;

$total = [];
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($subtotal / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>

<?php require 'includes/header.php'; ?>
<p class="greeting"><?= $greet ?></p>
<h2><?= strtoupper($product) ?> DISCOUNTS</h2>
<table>
    <tr><th>PADDLE</th><th>PRICE</th></tr>
    <?php foreach ($totals as $quantity => $price): ?>
        <tr>
            <td><?= $quantity ?> paddle<?= ($quantity == 1) ? ' ' : 's'?></td>
            <td>$<?= number_format($price, 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include 'includes/footer.php';
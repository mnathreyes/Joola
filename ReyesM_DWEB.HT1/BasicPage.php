<?php
$username = "Mark";
$pagbati = "Hello, " . $username;

$offer = [
    "Joola Perseus Pro V Paddle",
    3,
    180,
    160
];

$reg_price      = $offer[1] * $offer[2];
$usual_price    = $reg_price;
$casual_price   = $reg_price;
$offer_price    = $offer[1] * $offer[3];
$saving         = $usual_price- $offer_price;
?>

<?php require 'includes/header.php'; ?>

<section class="offer">
    <p class="greeting"><?= $pagbati ?></p>

    <p class="tag">MULTI-BUY OFFER</p>
    <div class="circle">Save $<?= $saving ?></div>
    <p>Buy <? $offer[1] ?> <?= $offer[0] ?>s for $<?= $offer_price ?> (usual price $<?= $casual_price ?>)</p>
</section>

<?php include 'includes/footer.php';
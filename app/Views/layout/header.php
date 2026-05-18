<?php
$pageTitle = $title ?? 'Delivery Agent';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div>
            <strong>FoodOrder</strong>
            <span>Delivery Agent</span>
        </div>

        <?php if (is_logged_in()) : ?>
            <nav>
                <a href="index.php?route=dashboard">Dashboard</a>
                <a href="index.php?route=available">Available</a>
                <a href="index.php?route=current">Current</a>
                <a href="index.php?route=history">History</a>
                <a href="index.php?route=earnings">Earnings</a>
                <a href="index.php?route=stats">Stats</a>
                <a href="index.php?route=profile">Profile</a>
                <a href="index.php?route=logout">Logout</a>
            </nav>
        <?php endif; ?>
    </header>

    <main class="container">


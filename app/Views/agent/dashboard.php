<section class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">Welcome, <?php echo e($agent['name']); ?>.</p>
    </div>

    <div class="status-toggle">
        <span id="onlineText"><?php echo $agent['is_online'] ? 'Online' : 'Offline'; ?></span>
        <label class="switch">
            <input type="checkbox" id="onlineToggle" <?php echo $agent['is_online'] ? 'checked' : ''; ?>>
            <span></span>
        </label>
    </div>
</section>

<div id="assignmentNotice" class="notice hidden"></div>

<section class="grid">
    <article class="card">
        <h2>Available Jobs</h2>
        <p class="big-number" id="availableCount"><?php echo e($availableCount); ?></p>
        <a class="button secondary" href="index.php?route=available">View available deliveries</a>
    </article>

    <article class="card">
        <h2>Current Delivery</h2>
        <?php if ($current) : ?>
            <p>Order #<?php echo e($current['id']); ?></p>
            <p class="muted"><?php echo e($current['restaurant_name']); ?></p>
            <a class="button secondary" href="index.php?route=current">Open details</a>
        <?php else : ?>
            <p class="muted">No active delivery right now.</p>
        <?php endif; ?>
    </article>

    <article class="card">
        <h2>Current Location</h2>
        <p><?php echo e($agent['current_location_text'] ?: 'Not set'); ?></p>
        <a class="button secondary" href="index.php?route=profile">Update profile</a>
    </article>
</section>


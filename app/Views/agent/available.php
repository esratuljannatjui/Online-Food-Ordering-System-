<section class="page-head">
    <div>
        <h1>Available Deliveries</h1>
        <p class="muted">Ready orders that do not have a delivery agent yet.</p>
    </div>
</section>

<div id="assignmentNotice" class="notice hidden"></div>

<?php if (!empty($_SESSION['flash_error'])) : ?>
    <div class="alert error"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
<?php endif; ?>

<?php if (!$agent['is_online']) : ?>
    <div class="alert warning">You are offline. Go online from the dashboard to receive new job notifications.</div>
<?php endif; ?>

<?php if (count($orders) === 0) : ?>
    <div class="empty">No ready delivery is available right now.</div>
<?php endif; ?>

<section class="list">
    <?php foreach ($orders as $order) : ?>
        <article class="card">
            <div class="row-between">
                <div>
                    <h2>Order #<?php echo e($order['id']); ?></h2>
                    <p><?php echo e($order['restaurant_name']); ?></p>
                    <p class="muted"><?php echo e($order['restaurant_address']); ?>, <?php echo e($order['restaurant_city']); ?></p>
                </div>
                <div class="amount">BDT <?php echo e(number_format($order['delivery_fee'], 2)); ?></div>
            </div>

            <p><strong>Deliver to:</strong> <?php echo e($order['delivery_address']); ?></p>
            <p><strong>Payment:</strong> <?php echo e($order['payment_method']); ?></p>

            <form method="post" action="index.php?route=accept_delivery">
                <input type="hidden" name="order_id" value="<?php echo e($order['id']); ?>">
                <button type="submit">Accept Delivery</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>

<section class="page-head">
    <div>
        <h1>Current Delivery</h1>
        <p class="muted">Keep the delivery status updated from pickup to delivery.</p>
    </div>
</section>

<?php if (!$current) : ?>
    <div class="empty">You do not have an active delivery.</div>
<?php else : ?>
    <section class="card detail-card" data-assignment-id="<?php echo e($current['assignment_id']); ?>">
        <div class="row-between">
            <div>
                <h2>Order #<?php echo e($current['id']); ?></h2>
                <p class="muted">Customer: <?php echo e($current['customer_name']); ?></p>
            </div>
            <span id="deliveryStatusBadge" class="badge"><?php echo e(ucwords(str_replace('_', ' ', $current['assignment_status']))); ?></span>
        </div>

        <div class="two-col">
            <div>
                <h3>Restaurant</h3>
                <p><?php echo e($current['restaurant_name']); ?></p>
                <p class="muted"><?php echo e($current['restaurant_address']); ?>, <?php echo e($current['restaurant_city']); ?></p>
            </div>

            <div>
                <h3>Delivery Address</h3>
                <p><?php echo e($current['delivery_address']); ?></p>
                <p class="muted">Instructions: <?php echo e($current['special_instructions'] ?: 'No special instructions'); ?></p>
            </div>
        </div>

        <div class="two-col">
            <div>
                <h3>Payment</h3>
                <p><?php echo e($current['payment_method']); ?></p>
            </div>

            <div>
                <h3>Delivery Earning</h3>
                <p>BDT <?php echo e(number_format($current['delivery_fee'], 2)); ?></p>
            </div>
        </div>

        <h3>Order Items</h3>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item) : ?>
                    <tr>
                        <td><?php echo e($item['name']); ?></td>
                        <td><?php echo e($item['quantity']); ?></td>
                        <td>BDT <?php echo e(number_format($item['unit_price'], 2)); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="actions" id="statusActions">
            <?php if ($current['assignment_status'] === 'accepted') : ?>
                <button type="button" class="status-button" data-next-status="picked_up">Mark Picked Up</button>
                <form method="post" action="index.php?route=decline_delivery">
                    <input type="hidden" name="assignment_id" value="<?php echo e($current['assignment_id']); ?>">
                    <button type="submit" class="danger">Decline</button>
                </form>
            <?php elseif ($current['assignment_status'] === 'picked_up') : ?>
                <button type="button" class="status-button" data-next-status="on_the_way">Mark On The Way</button>
            <?php elseif ($current['assignment_status'] === 'on_the_way') : ?>
                <button type="button" class="status-button" data-next-status="delivered">Mark Delivered</button>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

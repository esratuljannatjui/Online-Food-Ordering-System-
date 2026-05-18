<section class="page-head">
    <div>
        <h1>Delivery History</h1>
        <p class="muted">Completed deliveries with date, restaurant, area, and earning.</p>
    </div>
</section>

<?php if (count($deliveries) === 0) : ?>
    <div class="empty">No completed delivery yet.</div>
<?php else : ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Restaurant</th>
                <th>Customer Area</th>
                <th>Earning</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliveries as $delivery) : ?>
                <tr>
                    <td><?php echo e(date('d M Y, h:i A', strtotime($delivery['delivered_at']))); ?></td>
                    <td><?php echo e($delivery['restaurant_name']); ?></td>
                    <td><?php echo e($delivery['delivery_address']); ?></td>
                    <td>BDT <?php echo e(number_format($delivery['delivery_fee'], 2)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

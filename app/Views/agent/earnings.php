<section class="page-head">
    <div>
        <h1>Earnings</h1>
        <p class="muted">Delivery fees from completed orders.</p>
    </div>
</section>

<section class="grid">
    <article class="card">
        <h2>Today</h2>
        <p class="big-number">BDT <?php echo e(number_format($today, 2)); ?></p>
    </article>
    <article class="card">
        <h2>This Week</h2>
        <p class="big-number">BDT <?php echo e(number_format($week, 2)); ?></p>
    </article>
    <article class="card">
        <h2>This Month</h2>
        <p class="big-number">BDT <?php echo e(number_format($month, 2)); ?></p>
    </article>
    <article class="card">
        <h2>All Time</h2>
        <p class="big-number">BDT <?php echo e(number_format($allTime, 2)); ?></p>
    </article>
</section>

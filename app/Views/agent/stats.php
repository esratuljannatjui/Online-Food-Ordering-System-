<section class="page-head">
    <div>
        <h1>Performance Stats</h1>
        <p class="muted">Basic delivery performance report.</p>
    </div>
</section>

<section class="grid">
    <article class="card">
        <h2>Total Completed</h2>
        <p class="big-number"><?php echo e($stats['completed']); ?></p>
    </article>
    <article class="card">
        <h2>Average Delivery Time</h2>
        <p class="big-number"><?php echo e($stats['average_minutes']); ?> min</p>
    </article>
    <article class="card">
        <h2>Complaints</h2>
        <p class="big-number"><?php echo e($stats['complaints']); ?></p>
    </article>
</section>


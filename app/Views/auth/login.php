<section class="auth-box">
    <h1>Delivery Agent Login</h1>
    <p class="muted">Use your approved delivery agent account.</p>

    <?php if ($error) : ?>
        <div class="alert error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?route=login">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p class="small-link">
        New delivery agent?
        <a href="index.php?route=register">Register here</a>
    </p>
</section>


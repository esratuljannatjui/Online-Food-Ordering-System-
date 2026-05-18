<section class="auth-box">
    <h1>Agent Registration</h1>
    <p class="muted">Registration is sent to admin for approval.</p>

    <?php if ($error) : ?>
        <div class="alert error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <?php if ($success) : ?>
        <div class="alert success"><?php echo e($success); ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?route=register">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Vehicle Type</label>
        <select name="vehicle_type" required>
            <option value="">Select vehicle</option>
            <option value="Bicycle">Bicycle</option>
            <option value="Motorbike">Motorbike</option>
            <option value="Car">Car</option>
        </select>

        <label>Password</label>
        <input type="password" name="password" minlength="6" required>

        <button type="submit">Submit Registration</button>
    </form>

    <p class="small-link">
        Already approved?
        <a href="index.php?route=login">Login here</a>
    </p>
</section>


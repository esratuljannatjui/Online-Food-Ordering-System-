<section class="page-head">
    <div>
        <h1>My Profile</h1>
        <p class="muted">Update your contact, vehicle, location, and picture.</p>
    </div>
</section>

<?php if ($error) : ?>
    <div class="alert error"><?php echo e($error); ?></div>
<?php endif; ?>

<?php if ($success) : ?>
    <div class="alert success"><?php echo e($success); ?></div>
<?php endif; ?>

<section class="form-panel">
    <?php if (!empty($agent['profile_pic'])) : ?>
        <img class="profile-pic" src="<?php echo e($agent['profile_pic']); ?>" alt="Profile picture">
    <?php endif; ?>

    <form method="post" action="index.php?route=profile" enctype="multipart/form-data">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo e($agent['name']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo e($agent['phone']); ?>" required>

        <label>Vehicle Type</label>
        <select name="vehicle_type" required>
            <?php foreach (['Bicycle', 'Motorbike', 'Car'] as $vehicle) : ?>
                <option value="<?php echo e($vehicle); ?>" <?php echo $agent['vehicle_type'] === $vehicle ? 'selected' : ''; ?>>
                    <?php echo e($vehicle); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Current Location</label>
        <input type="text" name="current_location_text" value="<?php echo e($agent['current_location_text']); ?>">

        <label>Profile Picture</label>
        <input type="file" name="profile_pic" accept="image/*">

        <button type="submit">Save Changes</button>
    </form>
</section>

